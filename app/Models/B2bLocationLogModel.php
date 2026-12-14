<?php

namespace App\Models;

use CodeIgniter\Model;

class B2bLocationLogModel extends Model
{
    public const MAX_ACCURACY_METERS   = 50.0;
    public const STOP_RADIUS_METERS    = 35.0;
    public const STOP_MIN_SECONDS      = 600;  // 10 minutes
    public const GAP_ALERT_SECONDS     = 180;  // 3 minutes
    public const RETENTION_DAYS        = 90;

    protected $table         = 'b2b_location_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'attendance_id',
        'employee_id',
        'latitude',
        'longitude',
        'accuracy',
        'speed',
        'battery',
        'recorded_at',
        'created_at',
    ];

    /**
     * Haversine distance in metres between two coordinates.
     */
    public static function distanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000.0;
        $latFrom     = deg2rad($lat1);
        $lonFrom     = deg2rad($lon1);
        $latTo       = deg2rad($lat2);
        $lonTo       = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) + cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
        return $angle * $earthRadius;
    }

    /**
     * Delete location logs older than 90 days (safe throttled call or CLI cron).
     */
    public static function purgeExpiredLogs(bool $force = false): int
    {
        try {
            $db = \Config\Database::connect();
            if (!$db->tableExists('b2b_location_logs')) {
                return 0;
            }

            if (!$force) {
                $flagFile = WRITEPATH . 'cache' . DIRECTORY_SEPARATOR . 'b2b_loc_purge.txt';
                $today    = date('Y-m-d');
                if (is_file($flagFile) && trim((string) @file_get_contents($flagFile)) === $today) {
                    return 0;
                }
                @file_put_contents($flagFile, $today);
            }

            $cutoff = date('Y-m-d H:i:s', strtotime('-' . self::RETENTION_DAYS . ' days'));
            $db->table('b2b_location_logs')->where('recorded_at <', $cutoff)->delete();
            return (int) $db->affectedRows();
        } catch (\Throwable $e) {
            log_message('warning', 'B2B 90-day location purge failed: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Analyze ordered location points for an attendance session:
     * returns distance_km, travel_minutes, stop_minutes, stops (> 10 min), gaps (> 3 min), and timeline entries.
     */
    public static function analyzeRoute(array $attendance, array $points): array
    {
        $totalDistMeters = 0.0;
        $stops           = [];
        $gaps            = [];
        $timeline        = [];

        if (empty($points)) {
            $travelMin = 0;
            if (!empty($attendance['check_in_time']) && !empty($attendance['check_out_time'])) {
                $travelMin = max(0, (int) round((strtotime($attendance['check_out_time']) - strtotime($attendance['check_in_time'])) / 60));
            }
            return [
                'total_distance_km' => 0.0,
                'travel_minutes'    => $travelMin,
                'stop_minutes'      => 0,
                'stop_count'        => 0,
                'stops'             => [],
                'gaps'              => [],
                'timeline'          => [],
            ];
        }

        $count = count($points);

        // Calculate Haversine distance & tracking gaps (> 3 minutes)
        for ($i = 1; $i < $count; $i++) {
            $prev = $points[$i - 1];
            $curr = $points[$i];
            $dist = self::distanceMeters(
                (float) $prev['latitude'],
                (float) $prev['longitude'],
                (float) $curr['latitude'],
                (float) $curr['longitude']
            );
            // Ignore unrealistically huge GPS jumps (> 5 km in under 15 seconds)
            $dtSec = max(1, strtotime($curr['recorded_at']) - strtotime($prev['recorded_at']));
            if ($dtSec < 15 && $dist > 5000) {
                $dist = 0.0;
            }
            $totalDistMeters += $dist;

            if ($dtSec > self::GAP_ALERT_SECONDS) {
                $gaps[] = [
                    'from'             => $prev['recorded_at'],
                    'to'               => $curr['recorded_at'],
                    'duration_minutes' => (int) round($dtSec / 60),
                ];
            }
        }

        // Detect stops (> 10 minutes within STOP_RADIUS_METERS of cluster anchor)
        $clusterStartIdx = 0;
        $anchorLat       = (float) $points[0]['latitude'];
        $anchorLng       = (float) $points[0]['longitude'];

        $finalizeCluster = function (int $startIdx, int $endIdx) use ($points, &$stops, &$timeline): void {
            $startPt = $points[$startIdx];
            $endPt   = $points[$endIdx];
            $durSec  = max(0, strtotime($endPt['recorded_at']) - strtotime($startPt['recorded_at']));

            if ($durSec >= self::STOP_MIN_SECONDS) {
                $durMin = (int) round($durSec / 60);
                $stops[] = [
                    'latitude'         => (float) $startPt['latitude'],
                    'longitude'        => (float) $startPt['longitude'],
                    'arrival_time'     => $startPt['recorded_at'],
                    'departure_time'   => $endPt['recorded_at'],
                    'duration_minutes' => $durMin,
                ];
                $timeline[] = [
                    'time'             => $startPt['recorded_at'],
                    'end_time'         => $endPt['recorded_at'],
                    'latitude'         => (float) $startPt['latitude'],
                    'longitude'        => (float) $startPt['longitude'],
                    'activity'         => 'Stopped',
                    'duration_minutes' => $durMin,
                    'speed'            => (float) ($startPt['speed'] ?? 0),
                    'battery'          => $startPt['battery'],
                ];
            } elseif ($durSec >= 30 || $startIdx === 0) {
                $timeline[] = [
                    'time'             => $startPt['recorded_at'],
                    'end_time'         => $endPt['recorded_at'],
                    'latitude'         => (float) $endPt['latitude'],
                    'longitude'        => (float) $endPt['longitude'],
                    'activity'         => 'Moving',
                    'duration_minutes' => max(1, (int) round($durSec / 60)),
                    'speed'            => (float) ($endPt['speed'] ?? 0),
                    'battery'          => $endPt['battery'],
                ];
            }
        };

        for ($i = 1; $i < $count; $i++) {
            $lat  = (float) $points[$i]['latitude'];
            $lng  = (float) $points[$i]['longitude'];
            $dist = self::distanceMeters($anchorLat, $anchorLng, $lat, $lng);

            if ($dist > self::STOP_RADIUS_METERS) {
                $finalizeCluster($clusterStartIdx, $i - 1);
                $clusterStartIdx = $i;
                $anchorLat       = $lat;
                $anchorLng       = $lng;
            }
        }
        $finalizeCluster($clusterStartIdx, $count - 1);

        $stopMinutes = 0;
        foreach ($stops as $s) {
            $stopMinutes += (int) $s['duration_minutes'];
        }

        $firstTs = strtotime($attendance['check_in_time'] ?: $points[0]['recorded_at']);
        $lastTs  = strtotime($attendance['check_out_time'] ?: $points[$count - 1]['recorded_at']);
        $totalSpanMin = max(0, (int) round(($lastTs - $firstTs) / 60));
        $travelMin    = max(0, $totalSpanMin - $stopMinutes);

        return [
            'total_distance_km' => round($totalDistMeters / 1000.0, 2),
            'travel_minutes'    => $travelMin,
            'stop_minutes'      => $stopMinutes,
            'stop_count'        => count($stops),
            'stops'             => $stops,
            'gaps'              => $gaps,
            'timeline'          => $timeline,
        ];
    }

    /**
     * Get live latest locations for all currently checked-in B2B employees (branch-scoped).
     */
    public function getLiveCheckedInEmployees(?int $branchId = null): array
    {
        B2bCompanyModel::ensureTablesExist();
        $today = date('Y-m-d');

        $builder = $this->db->table('b2b_attendance a')
            ->select("a.id AS attendance_id, a.employee_id, a.branch_id, a.date, a.check_in_time,
                a.check_in_lat, a.check_in_lng, a.location_permission,
                e.employee_code, e.first_name, e.last_name, e.mobile, e.email,
                b.name AS branch_name, b.code AS branch_code,
                d.department_name, des.designation_name,
                l.latitude AS last_lat, l.longitude AS last_lng, l.accuracy AS last_accuracy,
                l.speed AS last_speed, l.battery AS last_battery, l.recorded_at AS last_recorded_at")
            ->join('b2b_employees e', 'e.id = a.employee_id AND e.deleted_at IS NULL', 'inner')
            ->join('branches b', 'b.id = COALESCE(a.branch_id, e.branch_id)', 'left')
            ->join('department d', 'd.id = e.department_id', 'left')
            ->join('designation des', 'des.id = e.designation_id', 'left')
            ->join(
                '(SELECT l1.* FROM b2b_location_logs l1 INNER JOIN (SELECT attendance_id, MAX(id) AS max_id FROM b2b_location_logs GROUP BY attendance_id) l2 ON l1.id = l2.max_id) l',
                'l.attendance_id = a.id',
                'left'
            )
            ->where('a.date', $today)
            ->where('a.status', 'checked_in');

        if ($branchId !== null && $branchId > 0) {
            $builder->where('COALESCE(a.branch_id, e.branch_id)', $branchId);
        }

        return $builder->orderBy('a.check_in_time', 'DESC')->get()->getResultArray();
    }
}
