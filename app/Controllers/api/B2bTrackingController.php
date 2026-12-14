<?php

namespace App\Controllers\Api;

use App\Models\B2bAttendanceModel;
use App\Models\B2bCompanyModel;
use App\Models\B2bEmployeeModel;
use App\Models\B2bLocationLogModel;
use App\Models\BranchModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class B2bTrackingController extends ResourceController
{
    private AuthService $authService;
    private B2bEmployeeModel $employeeModel;
    private B2bAttendanceModel $attendanceModel;
    private B2bLocationLogModel $locationModel;

    public function __construct()
    {
        $this->authService     = new AuthService(service('request'));
        $this->employeeModel   = new B2bEmployeeModel();
        $this->attendanceModel = new B2bAttendanceModel();
        $this->locationModel   = new B2bLocationLogModel();
        B2bCompanyModel::ensureTablesExist();
        helper(['b2b_permission_helper', 'company_helper']);
    }

    private function getInputPayload(): array
    {
        $contentType = strtolower((string) $this->request->getHeaderLine('Content-Type'));
        if (str_contains($contentType, 'application/json')) {
            $json = $this->request->getJSON(true);
            if (is_array($json)) {
                return $json;
            }
        }
        $post = $this->request->getPost();
        if (!empty($post)) {
            return $post;
        }
        $raw = $this->request->getRawInput();
        return is_array($raw) ? $raw : [];
    }

    /**
     * Resolve branch scope for Route Tracking managers/admins.
     */
    private function resolveRouteViewerScope(?object $user): array
    {
        $role          = strtolower((string) ($user->role ?? 'employee'));
        $isBranchLock  = in_array($role, ['branch_admin', 'department_manager'], true);
        $lockedBranch  = $isBranchLock ? (int) ($this->authService->getBranchId() ?? 0) : 0;
        $sessionBranch = (int) (session()->get('admin_active_branch') ?? 0);

        return [
            'role'           => $role,
            'branch_locked'  => $isBranchLock,
            'forced_branch'  => $lockedBranch,
            'default_branch' => $lockedBranch > 0 ? $lockedBranch : $sessionBranch,
        ];
    }

    private function requireRouteViewerPage()
    {
        $user = $this->authService->check();
        if (!$user) {
            return [null, null, redirect()->to('/login')->with('error', 'Please login to continue.')];
        }
        if (!b2b_can('b2b.routes', $user)) {
            return [null, null, redirect()->to('/dashboard')->with('error', 'You do not have permission to view B2B route tracking.')];
        }
        return [$user, $this->resolveRouteViewerScope($user), null];
    }

    private function requireRouteViewerApi()
    {
        $user = $this->authService->check();
        if (!$user) {
            return [null, null, $this->failUnauthorized('Unauthorized')];
        }
        if (!b2b_can('b2b.routes', $user)) {
            return [null, null, $this->failForbidden('Forbidden: You do not have permission to view B2B route tracking.')];
        }
        return [$user, $this->resolveRouteViewerScope($user), null];
    }

    private function sanitizePoint(array $pt): ?array
    {
        if (!isset($pt['latitude'], $pt['longitude'])) {
            return null;
        }
        $lat = (float) $pt['latitude'];
        $lng = (float) $pt['longitude'];
        if ($lat < -90.0 || $lat > 90.0 || $lng < -180.0 || $lng > 180.0 || ($lat == 0.0 && $lng == 0.0)) {
            return null;
        }

        $accuracy = isset($pt['accuracy']) ? (float) $pt['accuracy'] : 999.0;
        if ($accuracy < 0.0 || $accuracy > B2bLocationLogModel::MAX_ACCURACY_METERS) {
            return null; // Ignore readings worse than 50 metres
        }

        $speed = (isset($pt['speed']) && $pt['speed'] !== '' && $pt['speed'] !== null)
            ? max(0.0, round((float) $pt['speed'], 2))
            : null;

        $battery = null;
        if (isset($pt['battery']) && $pt['battery'] !== '' && $pt['battery'] !== null) {
            $b = (int) round((float) $pt['battery']);
            if ($b >= 0 && $b <= 100) {
                $battery = $b;
            }
        }

        $recordedAtRaw = trim((string) ($pt['recorded_at'] ?? ''));
        $ts            = $recordedAtRaw !== '' ? strtotime($recordedAtRaw) : time();
        if ($ts === false || $ts > (time() + 120)) {
            $ts = time();
        }

        return [
            'latitude'    => round($lat, 7),
            'longitude'   => round($lng, 7),
            'accuracy'    => round($accuracy, 2),
            'speed'       => $speed,
            'battery'     => $battery,
            'recorded_at' => date('Y-m-d H:i:s', $ts),
        ];
    }

    private function insertPointBatch(int $attendanceId, int $employeeId, array $rawPoints): array
    {
        $inserted = 0;
        $ignored  = 0;
        $now      = date('Y-m-d H:i:s');
        $db       = \Config\Database::connect();

        foreach ($rawPoints as $pt) {
            if (!is_array($pt)) {
                $ignored++;
                continue;
            }
            $clean = $this->sanitizePoint($pt);
            if ($clean === null) {
                $ignored++;
                continue;
            }

            // Avoid duplicate timestamps from offline retries
            $dup = $db->table('b2b_location_logs')
                ->select('id')
                ->where('attendance_id', $attendanceId)
                ->where('recorded_at', $clean['recorded_at'])
                ->get()
                ->getRowArray();
            if ($dup) {
                continue;
            }

            $this->locationModel->insert([
                'attendance_id' => $attendanceId,
                'employee_id'   => $employeeId,
                'latitude'      => $clean['latitude'],
                'longitude'     => $clean['longitude'],
                'accuracy'      => $clean['accuracy'],
                'speed'         => $clean['speed'],
                'battery'       => $clean['battery'],
                'recorded_at'   => $clean['recorded_at'],
                'created_at'    => $now,
            ]);
            $inserted++;
        }

        return ['inserted' => $inserted, 'ignored' => $ignored];
    }

    private function refreshAttendanceMetrics(int $attendanceId): array
    {
        $att = $this->attendanceModel->find($attendanceId);
        if (!$att) {
            return [];
        }
        $points = $this->locationModel
            ->where('attendance_id', $attendanceId)
            ->orderBy('recorded_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $analysis = B2bLocationLogModel::analyzeRoute($att, $points);
        $this->attendanceModel->update($attendanceId, [
            'total_distance_km' => $analysis['total_distance_km'],
            'travel_minutes'    => $analysis['travel_minutes'],
            'stop_minutes'      => $analysis['stop_minutes'],
            'stop_count'        => $analysis['stop_count'],
        ]);

        return $analysis;
    }

    private function formatDurationMinutes(int $minutes): string
    {
        if ($minutes <= 0) {
            return '0m';
        }
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;
        if ($h > 0 && $m > 0) {
            return "{$h}h {$m}m";
        }
        return $h > 0 ? "{$h}h" : "{$m}m";
    }

    private function getGeoCachePath(): string
    {
        return rtrim(WRITEPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR . 'b2b_geo_cache.json';
    }

    private function loadGeoCache(): array
    {
        $path = $this->getGeoCachePath();
        if (!is_file($path)) {
            return [];
        }
        $raw = @file_get_contents($path);
        $decoded = $raw ? json_decode($raw, true) : null;
        return is_array($decoded) ? $decoded : [];
    }

    private function saveGeoCache(array $cache): void
    {
        $path = $this->getGeoCachePath();
        $dir  = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents($path, json_encode($cache, JSON_UNESCAPED_UNICODE));
    }

    private function resolvePlaceName(?float $lat, ?float $lng, array &$cache, bool &$dirty, int &$remoteLeft): string
    {
        if ($lat === null || $lng === null) {
            return '';
        }
        $key = number_format($lat, 4, '.', '') . ',' . number_format($lng, 4, '.', '');
        if (!empty($cache[$key])) {
            return (string) $cache[$key];
        }
        if ($remoteLeft <= 0) {
            return '';
        }

        $remoteLeft--;
        $url = "https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat={$lat}&lon={$lng}&zoom=18&addressdetails=1";
        $ctx = stream_context_create([
            'http' => [
                'header'  => "User-Agent: KorviaHRPortal/1.0\r\nAccept-Language: en\r\n",
                'timeout' => 3,
            ],
        ]);
        $raw = @file_get_contents($url, false, $ctx);
        if (!$raw) {
            return '';
        }

        $data  = json_decode($raw, true);
        $addr  = is_array($data['address'] ?? null) ? $data['address'] : [];
        $parts = [];
        foreach (['amenity', 'shop', 'office', 'building', 'industrial', 'commercial', 'road', 'neighbourhood', 'suburb', 'residential', 'village', 'town', 'city', 'state_district', 'county'] as $field) {
            $val = trim((string) ($addr[$field] ?? ''));
            if ($val === '') {
                continue;
            }
            // Skip district duplicate if already captured in city
            $dup = false;
            foreach ($parts as $p) {
                if (strcasecmp($p, $val) === 0 || stripos($p, $val) !== false) {
                    $dup = true;
                    break;
                }
            }
            if (!$dup) {
                $parts[] = $val;
            }
            if (count($parts) >= 3) {
                break;
            }
        }

        $label = implode(', ', $parts);
        if ($label === '' && !empty($data['display_name'])) {
            $segs  = array_slice(array_map('trim', explode(',', (string) $data['display_name'])), 0, 3);
            $label = implode(', ', array_filter($segs));
        }

        if ($label !== '') {
            $cache[$key] = $label;
            $dirty       = true;
        }
        return $label;
    }

    // =========================================================================
    // PAGE VIEWS
    // =========================================================================

    /**
     * GET /b2b/route-tracking (Admin & permitted managers)
     */
    public function index()
    {
        [$user, $scope, $redirect] = $this->requireRouteViewerPage();
        if ($redirect) {
            return $redirect;
        }

        B2bLocationLogModel::purgeExpiredLogs(false);

        $branchModel = new BranchModel();
        $brQuery     = $branchModel->where('deleted_at IS NULL')->where('status', 'active');
        if ($scope['branch_locked'] && $scope['forced_branch'] > 0) {
            $brQuery->where('id', $scope['forced_branch']);
        }
        $branches = $brQuery->orderBy('name', 'ASC')->findAll();

        $empFilters = [];
        if ($scope['branch_locked'] && $scope['forced_branch'] > 0) {
            $empFilters['branch_id'] = $scope['forced_branch'];
        }
        $employees = $this->employeeModel->getEmployeesList($empFilters);

        $reqBranch = (int) ($this->request->getGet('branch_id') ?? $scope['default_branch']);
        if ($scope['branch_locked'] && $scope['forced_branch'] > 0) {
            $reqBranch = $scope['forced_branch'];
        }
        $reqEmp  = (int) ($this->request->getGet('employee_id') ?? ($employees[0]['id'] ?? 0));
        $reqDate = trim((string) ($this->request->getGet('date') ?? date('Y-m-d')));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $reqDate)) {
            $reqDate = date('Y-m-d');
        }

        return view('b2b/route_tracking', [
            'branches'       => $branches,
            'employees'      => $employees,
            'selectedBranch' => $reqBranch,
            'selectedEmpId'  => $reqEmp,
            'selectedDate'   => $reqDate,
            'branchLocked'   => $scope['branch_locked'],
            'mapsApiKey'     => trim((string) (env('GOOGLE_MAPS_API_KEY') ?? '')),
        ]);
    }

    /**
     * GET /b2b/my-route (Duty Check-In & Client/Location Table View — restricted by b2b.duty permission)
     */
    public function myRoutePage()
    {
        $user = $this->authService->check();
        if (!$user) {
            return redirect()->to('/login')->with('error', 'Please login to continue.');
        }
        if (!b2b_can('b2b.duty', $user)) {
            return redirect()->to('/dashboard')->with('error', 'You do not have permission to access B2B Duty Check-In & Route Tracking.');
        }

        B2bLocationLogModel::purgeExpiredLogs(false);

        $scope       = $this->resolveRouteViewerScope($user);
        $branchModel = new BranchModel();
        $brQuery     = $branchModel->where('deleted_at IS NULL')->where('status', 'active');
        if ($scope['branch_locked'] && $scope['forced_branch'] > 0) {
            $brQuery->where('id', $scope['forced_branch']);
        }
        $branches = $brQuery->orderBy('name', 'ASC')->findAll();

        $empFilters = [];
        if ($scope['branch_locked'] && $scope['forced_branch'] > 0) {
            $empFilters['branch_id'] = $scope['forced_branch'];
        }
        $employees = $this->employeeModel->getEmployeesList($empFilters);

        $b2bEmp     = $this->employeeModel->findByAuthUser($user);
        $activeAtt  = $b2bEmp ? $this->attendanceModel->getActiveAttendance((int) $b2bEmp['id']) : null;
        $todayAll   = $b2bEmp ? $this->attendanceModel->where('employee_id', (int) $b2bEmp['id'])->where('date', date('Y-m-d'))->orderBy('id', 'DESC')->first() : null;
        $pointsCnt  = $activeAtt ? (int) $this->locationModel->where('attendance_id', (int) $activeAtt['id'])->countAllResults() : 0;

        return view('b2b/my_route', [
            'employee'         => $b2bEmp,
            'activeAttendance' => $activeAtt,
            'todayAttendance'  => $todayAll,
            'loggedPoints'     => $pointsCnt,
            'branches'         => $branches,
            'employees'        => $employees,
            'selectedBranch'   => $scope['default_branch'],
            'branchLocked'     => $scope['branch_locked'],
            'defaultFromDate'  => date('Y-m-01'),
            'defaultToDate'    => date('Y-m-d'),
            'canViewRoutes'    => b2b_can('b2b.routes', $user),
        ]);
    }

    // =========================================================================
    // EMPLOYEE SELF-TRACKING APIS (Authenticated — strict own data only)
    // =========================================================================

    /**
     * GET api/b2b/tracking/my-status
     */
    public function myStatus()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!b2b_can('b2b.duty', $user)) {
            return $this->failForbidden('Forbidden: You do not have permission to access B2B Duty Check-In & Route Tracking.');
        }

        $emp = $this->employeeModel->findByAuthUser($user);
        if (!$emp) {
            return $this->respond([
                'status'           => false,
                'linked'           => false,
                'message'          => 'Your user account is not linked to an active B2B Employee record.',
                'tracking_on'      => false,
            ], 404);
        }

        $activeAtt = $this->attendanceModel->getActiveAttendance((int) $emp['id']);
        $todayAtt  = $this->attendanceModel->where('employee_id', (int) $emp['id'])->where('date', date('Y-m-d'))->orderBy('id', 'DESC')->first();
        $ptCount   = $activeAtt ? (int) $this->locationModel->where('attendance_id', (int) $activeAtt['id'])->countAllResults() : 0;

        return $this->respond([
            'status'           => true,
            'linked'           => true,
            'tracking_on'      => (bool) $activeAtt,
            'employee'         => [
                'id'            => (int) $emp['id'],
                'employee_code' => $emp['employee_code'],
                'name'          => trim(($emp['first_name'] ?? '') . ' ' . ($emp['last_name'] ?? '')),
                'branch_name'   => $emp['branch_name'] ?? '—',
            ],
            'active_attendance' => $activeAtt,
            'today_attendance'  => $todayAtt,
            'logged_points'     => $ptCount,
        ]);
    }

    /**
     * POST api/b2b/tracking/check-in
     */
    public function checkIn()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!b2b_can('b2b.duty', $user)) {
            return $this->failForbidden('Forbidden: You do not have permission to access B2B Duty Check-In & Route Tracking.');
        }

        $emp = $this->employeeModel->findByAuthUser($user);
        if (!$emp) {
            return $this->failForbidden('Forbidden: Only a linked B2B employee can check in for route tracking.');
        }
        if (strtolower((string) ($emp['status'] ?? 'active')) !== 'active') {
            return $this->failForbidden('Your B2B employee profile is inactive.');
        }

        $input   = $this->getInputPayload();
        $consent = !empty($input['consent_given']);
        if (!$consent) {
            return $this->failValidationErrors(['consent_given' => 'Employee tracking consent is required before check-in.']);
        }

        $empId = (int) $emp['id'];
        $today = date('Y-m-d');
        $existing = $this->attendanceModel->getActiveAttendance($empId, $today);
        if ($existing) {
            return $this->respond([
                'status'        => true,
                'message'       => 'Already checked in. Tracking is ON.',
                'attendance_id' => (int) $existing['id'],
                'tracking_on'   => true,
            ]);
        }

        $locPerm = strtolower(trim((string) ($input['location_permission'] ?? 'granted')));
        if (!in_array($locPerm, ['granted', 'denied', 'prompt', 'unavailable'], true)) {
            $locPerm = 'granted';
        }

        $lat = isset($input['latitude']) && is_numeric($input['latitude']) ? round((float) $input['latitude'], 7) : null;
        $lng = isset($input['longitude']) && is_numeric($input['longitude']) ? round((float) $input['longitude'], 7) : null;
        $now = date('Y-m-d H:i:s');

        $inAddr = trim((string) ($input['address'] ?? ''));
        if ($inAddr === '' && $lat !== null && $lng !== null) {
            $gCache = $this->loadGeoCache();
            $gDirty = false;
            $gBudget = 1;
            $inAddr = $this->resolvePlaceName($lat, $lng, $gCache, $gDirty, $gBudget);
            if ($gDirty) {
                $this->saveGeoCache($gCache);
            }
        }

        $attId = $this->attendanceModel->insert([
            'employee_id'         => $empId,
            'branch_id'           => !empty($emp['branch_id']) ? (int) $emp['branch_id'] : null,
            'date'                => $today,
            'check_in_time'       => $now,
            'check_in_lat'        => $lat,
            'check_in_lng'        => $lng,
            'check_in_address'    => $inAddr !== '' ? $inAddr : null,
            'consent_given'       => 1,
            'consent_at'          => $now,
            'location_permission' => $locPerm,
            'status'              => 'checked_in',
        ], true);

        if ($lat !== null && $lng !== null) {
            $this->insertPointBatch($attId, $empId, [[
                'latitude'    => $lat,
                'longitude'   => $lng,
                'accuracy'    => $input['accuracy'] ?? 20,
                'speed'       => $input['speed'] ?? 0,
                'battery'     => $input['battery'] ?? null,
                'recorded_at' => $now,
            ]]);
        }

        return $this->respondCreated([
            'status'        => true,
            'message'       => 'Checked in successfully. Tracking is ON.',
            'attendance_id' => $attId,
            'tracking_on'   => true,
            'check_in_time' => $now,
        ]);
    }

    /**
     * POST api/b2b/tracking/location (Accepts single point or points[] batch)
     */
    public function logLocation()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!b2b_can('b2b.duty', $user)) {
            return $this->failForbidden('Forbidden: You do not have permission to access B2B Duty Check-In & Route Tracking.');
        }

        $emp = $this->employeeModel->findByAuthUser($user);
        if (!$emp) {
            return $this->failForbidden('Forbidden: Only a linked B2B employee can send location data.');
        }

        $empId     = (int) $emp['id'];
        $activeAtt = $this->attendanceModel->getActiveAttendance($empId);
        if (!$activeAtt) {
            return $this->respond([
                'status'      => false,
                'tracking_on' => false,
                'message'     => 'Tracking is OFF: Please check in before sending location updates.',
            ], 409);
        }

        $input     = $this->getInputPayload();
        $rawPoints = [];
        if (isset($input['points']) && is_array($input['points'])) {
            $rawPoints = $input['points'];
        } elseif (isset($input['latitude'], $input['longitude'])) {
            $rawPoints = [$input];
        }

        if (empty($rawPoints)) {
            return $this->failValidationErrors(['points' => 'No valid location points provided.']);
        }

        $counts = $this->insertPointBatch((int) $activeAtt['id'], $empId, $rawPoints);
        if ($counts['inserted'] > 0) {
            $this->refreshAttendanceMetrics((int) $activeAtt['id']);
        }

        return $this->respond([
            'status'      => true,
            'tracking_on' => true,
            'inserted'    => $counts['inserted'],
            'ignored'     => $counts['ignored'],
            'message'     => $counts['inserted'] > 0
                ? "{$counts['inserted']} point(s) synced."
                : 'Point(s) skipped (accuracy > 50m or duplicate).',
        ]);
    }

    /**
     * POST api/b2b/tracking/check-out
     */
    public function checkOut()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!b2b_can('b2b.duty', $user)) {
            return $this->failForbidden('Forbidden: You do not have permission to access B2B Duty Check-In & Route Tracking.');
        }

        $emp = $this->employeeModel->findByAuthUser($user);
        if (!$emp) {
            return $this->failForbidden('Forbidden: Only a linked B2B employee can check out.');
        }

        $empId     = (int) $emp['id'];
        $activeAtt = $this->attendanceModel->getActiveAttendance($empId);
        if (!$activeAtt) {
            return $this->respond([
                'status'      => false,
                'tracking_on' => false,
                'message'     => 'No active check-in found for today.',
            ], 409);
        }

        $input = $this->getInputPayload();
        if (!empty($input['points']) && is_array($input['points'])) {
            $this->insertPointBatch((int) $activeAtt['id'], $empId, $input['points']);
        }

        $lat = isset($input['latitude']) && is_numeric($input['latitude']) ? round((float) $input['latitude'], 7) : null;
        $lng = isset($input['longitude']) && is_numeric($input['longitude']) ? round((float) $input['longitude'], 7) : null;
        $now = date('Y-m-d H:i:s');

        if ($lat !== null && $lng !== null) {
            $this->insertPointBatch((int) $activeAtt['id'], $empId, [[
                'latitude'    => $lat,
                'longitude'   => $lng,
                'accuracy'    => $input['accuracy'] ?? 20,
                'speed'       => $input['speed'] ?? 0,
                'battery'     => $input['battery'] ?? null,
                'recorded_at' => $now,
            ]]);
        }

        $outAddr = trim((string) ($input['address'] ?? ''));
        if ($outAddr === '' && $lat !== null && $lng !== null) {
            $gCache = $this->loadGeoCache();
            $gDirty = false;
            $gBudget = 1;
            $outAddr = $this->resolvePlaceName($lat, $lng, $gCache, $gDirty, $gBudget);
            if ($gDirty) {
                $this->saveGeoCache($gCache);
            }
        }

        $this->attendanceModel->update((int) $activeAtt['id'], [
            'check_out_time'    => $now,
            'check_out_lat'     => $lat,
            'check_out_lng'     => $lng,
            'check_out_address' => $outAddr !== '' ? $outAddr : null,
            'status'            => 'checked_out',
        ]);

        $metrics = $this->refreshAttendanceMetrics((int) $activeAtt['id']);

        return $this->respond([
            'status'      => true,
            'tracking_on' => false,
            'message'     => 'Checked out successfully. Tracking stopped.',
            'summary'     => $metrics,
        ]);
    }

    // =========================================================================
    // ADMIN / MANAGER ROUTE ANALYTICS, LIVE VIEW & EXPORTS
    // =========================================================================

    /**
     * GET api/b2b/tracking/route?employee_id=&date=YYYY-MM-DD
     */
    public function getRoute()
    {
        [$user, $scope, $err] = $this->requireRouteViewerApi();
        if ($err) {
            return $err;
        }

        B2bLocationLogModel::purgeExpiredLogs(false);

        $empId = (int) ($this->request->getGet('employee_id') ?? 0);
        $date  = trim((string) ($this->request->getGet('date') ?? date('Y-m-d')));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = date('Y-m-d');
        }

        if ($empId <= 0) {
            return $this->failValidationErrors(['employee_id' => 'Please select a valid B2B employee.']);
        }

        $emp = $this->employeeModel->getEmployeeProfile($empId);
        if (!$emp) {
            return $this->failNotFound('B2B employee not found.');
        }

        if ($scope['branch_locked'] && $scope['forced_branch'] > 0 && (int) ($emp['branch_id'] ?? 0) !== $scope['forced_branch']) {
            return $this->failForbidden('Forbidden: You can only view routes for employees in your branch.');
        }

        $attendance = $this->attendanceModel
            ->where('employee_id', $empId)
            ->where('date', $date)
            ->orderBy('id', 'DESC')
            ->first();

        if (!$attendance) {
            return $this->respond([
                'status'         => true,
                'has_attendance' => false,
                'employee'       => $emp,
                'date'           => $date,
                'message'        => 'No check-in or route tracking data recorded for this employee on ' . date('d M Y', strtotime($date)) . '.',
            ]);
        }

        $points = $this->locationModel
            ->where('attendance_id', (int) $attendance['id'])
            ->where('accuracy <=', B2bLocationLogModel::MAX_ACCURACY_METERS)
            ->orderBy('recorded_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $analysis = B2bLocationLogModel::analyzeRoute($attendance, $points);

        return $this->respond([
            'status'                  => true,
            'has_attendance'          => true,
            'has_points'              => !empty($points),
            'location_permission_off' => (($attendance['location_permission'] ?? 'granted') !== 'granted'),
            'employee'                => [
                'id'            => (int) $emp['id'],
                'employee_code' => $emp['employee_code'],
                'name'          => trim(($emp['first_name'] ?? '') . ' ' . ($emp['last_name'] ?? '')),
                'branch_name'   => $emp['branch_name'] ?? '—',
                'mobile'        => $emp['mobile'] ?? '—',
            ],
            'date'                    => $date,
            'attendance'              => $attendance,
            'points'                  => $points,
            'stops'                   => $analysis['stops'],
            'gaps'                    => $analysis['gaps'],
            'timeline'                => $analysis['timeline'],
            'summary'                 => [
                'check_in_time'     => $attendance['check_in_time'],
                'check_out_time'    => $attendance['check_out_time'],
                'total_distance_km' => $analysis['total_distance_km'],
                'travel_minutes'    => $analysis['travel_minutes'],
                'travel_display'    => $this->formatDurationMinutes($analysis['travel_minutes']),
                'stop_minutes'      => $analysis['stop_minutes'],
                'stop_display'      => $this->formatDurationMinutes($analysis['stop_minutes']),
                'stop_count'        => $analysis['stop_count'],
            ],
        ]);
    }

    /**
     * GET api/b2b/tracking/report?branch_id=&employee_id=&from_date=&to_date=
     */
    public function getReport()
    {
        [$user, $scope, $err] = $this->requireRouteViewerApi();
        if ($err) {
            return $err;
        }

        $branchId = (int) ($this->request->getGet('branch_id') ?? 0);
        if ($scope['branch_locked'] && $scope['forced_branch'] > 0) {
            $branchId = $scope['forced_branch'];
        }
        $empId    = (int) ($this->request->getGet('employee_id') ?? 0);
        $fromDate = trim((string) ($this->request->getGet('from_date') ?? date('Y-m-01')));
        $toDate   = trim((string) ($this->request->getGet('to_date') ?? date('Y-m-t')));

        $rows = $this->attendanceModel->getDateWiseReport($branchId ?: null, $empId ?: null, $fromDate, $toDate);
        $formatted = [];
        foreach ($rows as $r) {
            $workMin = 0;
            if (!empty($r['check_in_time'])) {
                $endTs   = !empty($r['check_out_time']) ? strtotime($r['check_out_time']) : time();
                $workMin = max(0, (int) round(($endTs - strtotime($r['check_in_time'])) / 60));
            }
            $formatted[] = [
                'attendance_id'     => (int) $r['id'],
                'employee_id'       => (int) $r['employee_id'],
                'employee_code'     => $r['employee_code'],
                'employee_name'     => trim(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? '')),
                'branch_name'       => $r['branch_name'] ?? '—',
                'date'              => $r['date'],
                'check_in_time'     => $r['check_in_time'],
                'check_out_time'    => $r['check_out_time'],
                'hours_display'     => $this->formatDurationMinutes($workMin),
                'total_distance_km' => (float) ($r['total_distance_km'] ?? 0),
                'stop_count'        => (int) ($r['stop_count'] ?? 0),
                'status'            => $r['status'],
            ];
        }

        return $this->respond([
            'status' => true,
            'data'   => $formatted,
        ]);
    }

    /**
     * GET api/b2b/tracking/duty-logs
     * Returns table-ready B2B employee check-in, check-out, client/stop & waypoint locations.
     */
    public function dutyLogs()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!b2b_can('b2b.duty', $user)) {
            return $this->failForbidden('Forbidden: You do not have permission to view B2B Duty Check-In records.');
        }

        $scope    = $this->resolveRouteViewerScope($user);
        $branchId = (int) ($this->request->getGet('branch_id') ?? $scope['default_branch']);
        if ($scope['branch_locked'] && $scope['forced_branch'] > 0) {
            $branchId = $scope['forced_branch'];
        }

        $empId    = (int) ($this->request->getGet('employee_id') ?? 0);
        $status   = strtolower(trim((string) ($this->request->getGet('status') ?? '')));
        $search   = strtolower(trim((string) ($this->request->getGet('search') ?? '')));
        $fromDate = trim((string) ($this->request->getGet('from_date') ?? date('Y-m-01')));
        $toDate   = trim((string) ($this->request->getGet('to_date') ?? date('Y-m-d')));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromDate)) {
            $fromDate = date('Y-m-01');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $toDate)) {
            $toDate = date('Y-m-d');
        }

        $rows = $this->attendanceModel->getDateWiseReport($branchId ?: null, $empId ?: null, $fromDate, $toDate);

        // Batch load filtered GPS points for all fetched attendance sessions
        $attIds = array_values(array_filter(array_map(static fn($r) => (int) ($r['id'] ?? 0), $rows)));
        $pointsByAtt = [];
        if (!empty($attIds)) {
            $ptRows = $this->locationModel
                ->whereIn('attendance_id', $attIds)
                ->where('accuracy <=', B2bLocationLogModel::MAX_ACCURACY_METERS)
                ->orderBy('recorded_at', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll();
            foreach ($ptRows as $pt) {
                $pointsByAtt[(int) $pt['attendance_id']][] = $pt;
            }
        }

        $list         = [];
        $activeCount  = 0;
        $totalStops   = 0;
        $totalDistKm  = 0.0;
        $geoCache     = $this->loadGeoCache();
        $geoDirty     = false;
        $geoBudget    = 18;

        foreach ($rows as $r) {
            $rowStatus = strtolower((string) ($r['status'] ?? 'checked_in'));
            if ($status !== '' && $rowStatus !== $status) {
                continue;
            }

            $attId    = (int) $r['id'];
            $pts      = $pointsByAtt[$attId] ?? [];
            $analysis = B2bLocationLogModel::analyzeRoute($r, $pts);

            $inLat = $r['check_in_lat'] !== null ? (float) $r['check_in_lat'] : null;
            $inLng = $r['check_in_lng'] !== null ? (float) $r['check_in_lng'] : null;
            $inAddr = trim((string) ($r['check_in_address'] ?? ''));
            if ($inAddr === '' && $inLat !== null && $inLng !== null) {
                $inAddr = $this->resolvePlaceName($inLat, $inLng, $geoCache, $geoDirty, $geoBudget);
                if ($inAddr !== '') {
                    $this->attendanceModel->update($attId, ['check_in_address' => $inAddr]);
                }
            }

            $outLat = $r['check_out_lat'] !== null ? (float) $r['check_out_lat'] : null;
            $outLng = $r['check_out_lng'] !== null ? (float) $r['check_out_lng'] : null;
            $outAddr = trim((string) ($r['check_out_address'] ?? ''));
            if ($outAddr === '' && $outLat !== null && $outLng !== null) {
                $outAddr = $this->resolvePlaceName($outLat, $outLng, $geoCache, $geoDirty, $geoBudget);
                if ($outAddr !== '') {
                    $this->attendanceModel->update($attId, ['check_out_address' => $outAddr]);
                }
            }

            $lastPt  = !empty($pts) ? end($pts) : null;
            $lastLat = $lastPt ? (float) $lastPt['latitude'] : null;
            $lastLng = $lastPt ? (float) $lastPt['longitude'] : null;
            $lastLoc = ($lastLat !== null && $lastLng !== null)
                ? $this->resolvePlaceName($lastLat, $lastLng, $geoCache, $geoDirty, $geoBudget)
                : '';

            $resolvedStops = [];
            foreach ($analysis['stops'] as $stop) {
                $sLoc = $this->resolvePlaceName((float) $stop['latitude'], (float) $stop['longitude'], $geoCache, $geoDirty, $geoBudget);
                $stop['location_name'] = $sLoc;
                $resolvedStops[] = $stop;
            }

            // Extract distinct client/business visit waypoints (> 80m apart) in addition to >10m stops
            $waypoints = [];
            $lastWpLat = null;
            $lastWpLng = null;
            $wpCacheOnly = 0;
            foreach ($pts as $pt) {
                $pLat = (float) $pt['latitude'];
                $pLng = (float) $pt['longitude'];
                if ($lastWpLat === null || B2bLocationLogModel::distanceMeters($lastWpLat, $lastWpLng, $pLat, $pLng) >= 80.0) {
                    $wLoc = $this->resolvePlaceName($pLat, $pLng, $geoCache, $geoDirty, $wpCacheOnly);
                    $waypoints[] = [
                        'latitude'      => round($pLat, 6),
                        'longitude'     => round($pLng, 6),
                        'recorded_at'   => $pt['recorded_at'],
                        'location_name' => $wLoc,
                        'speed'         => $pt['speed'] !== null ? (float) $pt['speed'] : null,
                        'battery'       => $pt['battery'] !== null ? (int) $pt['battery'] : null,
                    ];
                    $lastWpLat = $pLat;
                    $lastWpLng = $pLng;
                }
            }

            $fullName = trim(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? ''));
            if ($search !== '') {
                $stopNames = implode(' ', array_map(static fn($s) => (string) ($s['location_name'] ?? ''), $resolvedStops));
                $hay = strtolower(implode(' ', [
                    (string) ($r['employee_code'] ?? ''),
                    $fullName,
                    (string) ($r['mobile'] ?? ''),
                    (string) ($r['branch_name'] ?? ''),
                    (string) ($r['company_name'] ?? ''),
                    (string) ($r['work_location'] ?? ''),
                    $inAddr,
                    $outAddr,
                    $lastLoc,
                    $stopNames,
                ]));
                if (strpos($hay, $search) === false) {
                    continue;
                }
            }

            $distKm  = $analysis['total_distance_km'] > 0 ? $analysis['total_distance_km'] : (float) ($r['total_distance_km'] ?? 0);
            $stopCnt = $analysis['stop_count'] > 0 ? $analysis['stop_count'] : (int) ($r['stop_count'] ?? 0);

            if ($rowStatus === 'checked_in') {
                $activeCount++;
            }
            $totalStops  += $stopCnt;
            $totalDistKm += $distKm;

            $list[] = [
                'attendance_id'      => $attId,
                'employee_id'        => (int) $r['employee_id'],
                'employee_code'      => $r['employee_code'] ?? '',
                'employee_name'      => $fullName,
                'mobile'             => $r['mobile'] ?? '—',
                'branch_id'          => (int) ($r['branch_id'] ?? 0),
                'branch_name'        => $r['branch_name'] ?? '—',
                'company_name'       => $r['company_name'] ?? '',
                'work_location'      => $r['work_location'] ?? '',
                'department_name'    => $r['department_name'] ?? '',
                'designation_name'   => $r['designation_name'] ?? '',
                'date'               => $r['date'],
                'status'             => $rowStatus,
                'check_in_time'      => $r['check_in_time'],
                'check_in_lat'       => $inLat,
                'check_in_lng'       => $inLng,
                'check_in_address'   => $inAddr,
                'check_out_time'     => $r['check_out_time'],
                'check_out_lat'      => $outLat,
                'check_out_lng'      => $outLng,
                'check_out_address'  => $outAddr,
                'last_lat'           => $lastLat,
                'last_lng'           => $lastLng,
                'last_location'      => $lastLoc,
                'last_recorded_at'   => $lastPt ? $lastPt['recorded_at'] : null,
                'total_distance_km'  => round($distKm, 2),
                'travel_minutes'     => (int) $analysis['travel_minutes'],
                'travel_display'     => $this->formatDurationMinutes((int) $analysis['travel_minutes']),
                'stop_minutes'       => (int) $analysis['stop_minutes'],
                'stop_display'       => $this->formatDurationMinutes((int) $analysis['stop_minutes']),
                'stop_count'         => $stopCnt,
                'point_count'        => count($pts),
                'stops'              => $resolvedStops,
                'waypoints'          => array_slice($waypoints, 0, 20),
            ];
        }

        if ($geoDirty) {
            $this->saveGeoCache($geoCache);
        }

        return $this->respond([
            'status'  => true,
            'summary' => [
                'active_count'      => $activeCount,
                'total_sessions'    => count($list),
                'total_stops'       => $totalStops,
                'total_distance_km' => round($totalDistKm, 2),
            ],
            'data'    => $list,
        ]);
    }

    /**
     * GET api/b2b/tracking/live?branch_id=
     */
    public function live()
    {
        [$user, $scope, $err] = $this->requireRouteViewerApi();
        if ($err) {
            return $err;
        }

        $branchId = (int) ($this->request->getGet('branch_id') ?? 0);
        if ($scope['branch_locked'] && $scope['forced_branch'] > 0) {
            $branchId = $scope['forced_branch'];
        }

        $rows = $this->locationModel->getLiveCheckedInEmployees($branchId ?: null);
        $list = [];
        foreach ($rows as $r) {
            $lat = $r['last_lat'] ?? $r['check_in_lat'];
            $lng = $r['last_lng'] ?? $r['check_in_lng'];
            $list[] = [
                'attendance_id'    => (int) $r['attendance_id'],
                'employee_id'      => (int) $r['employee_id'],
                'employee_code'    => $r['employee_code'],
                'name'             => trim(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? '')),
                'branch_name'      => $r['branch_name'] ?? '—',
                'designation_name' => $r['designation_name'] ?? 'B2B Staff',
                'mobile'           => $r['mobile'] ?? '—',
                'check_in_time'    => $r['check_in_time'],
                'latitude'         => $lat !== null ? (float) $lat : null,
                'longitude'        => $lng !== null ? (float) $lng : null,
                'accuracy'         => $r['last_accuracy'] !== null ? (float) $r['last_accuracy'] : null,
                'speed'            => $r['last_speed'] !== null ? (float) $r['last_speed'] : 0.0,
                'battery'          => $r['last_battery'] !== null ? (int) $r['last_battery'] : null,
                'recorded_at'      => $r['last_recorded_at'] ?? $r['check_in_time'],
                'location_off'     => (($r['location_permission'] ?? 'granted') !== 'granted') || ($lat === null || $lng === null),
            ];
        }

        return $this->respond([
            'status'       => true,
            'refreshed_at' => date('Y-m-d H:i:s'),
            'data'         => $list,
        ]);
    }

    /**
     * GET api/b2b/tracking/export-excel
     */
    public function exportExcel()
    {
        [$user, $scope, $err] = $this->requireRouteViewerApi();
        if ($err) {
            return $err;
        }

        $branchId = (int) ($this->request->getGet('branch_id') ?? 0);
        if ($scope['branch_locked'] && $scope['forced_branch'] > 0) {
            $branchId = $scope['forced_branch'];
        }
        $empId    = (int) ($this->request->getGet('employee_id') ?? 0);
        $fromDate = trim((string) ($this->request->getGet('from_date') ?? date('Y-m-01')));
        $toDate   = trim((string) ($this->request->getGet('to_date') ?? date('Y-m-t')));

        $rows = $this->attendanceModel->getDateWiseReport($branchId ?: null, $empId ?: null, $fromDate, $toDate);

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('B2B Route Report');

        $sheet->setCellValue('A1', getCompanyName() . ' — B2B Employee Route Tracking Report');
        $sheet->mergeCells('A1:I1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $sheet->setCellValue('A2', "Period: {$fromDate} to {$toDate}");
        $sheet->mergeCells('A2:I2');

        $headers = ['Date', 'Emp ID', 'Employee Name', 'B2B Branch', 'Check-In', 'Check-Out', 'Hours', 'Distance (km)', 'Stops'];
        $col     = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '4', $h);
            $col++;
        }

        $sheet->getStyle('A4:I4')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B3D2E']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);

        $rNum = 5;
        foreach ($rows as $r) {
            $workMin = 0;
            if (!empty($r['check_in_time'])) {
                $endTs   = !empty($r['check_out_time']) ? strtotime($r['check_out_time']) : time();
                $workMin = max(0, (int) round(($endTs - strtotime($r['check_in_time'])) / 60));
            }
            $sheet->setCellValue("A{$rNum}", $r['date']);
            $sheet->setCellValue("B{$rNum}", $r['employee_code']);
            $sheet->setCellValue("C{$rNum}", trim(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? '')));
            $sheet->setCellValue("D{$rNum}", $r['branch_name'] ?? '—');
            $sheet->setCellValue("E{$rNum}", $r['check_in_time'] ? date('d M Y H:i', strtotime($r['check_in_time'])) : '—');
            $sheet->setCellValue("F{$rNum}", $r['check_out_time'] ? date('d M Y H:i', strtotime($r['check_out_time'])) : 'Checked In');
            $sheet->setCellValue("G{$rNum}", $this->formatDurationMinutes($workMin));
            $sheet->setCellValue("H{$rNum}", round((float) ($r['total_distance_km'] ?? 0), 2));
            $sheet->setCellValue("I{$rNum}", (int) ($r['stop_count'] ?? 0));
            $rNum++;
        }

        foreach (range('A', 'I') as $colLetter) {
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $writer   = new Xlsx($spreadsheet);
        $filename = 'B2B_Route_Report_' . date('Ymd_His') . '.xlsx';
        ob_start();
        $writer->save('php://output');
        $xlsxContent = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($xlsxContent);
    }

    /**
     * GET api/b2b/tracking/export-pdf
     */
    public function exportPdf()
    {
        [$user, $scope, $err] = $this->requireRouteViewerApi();
        if ($err) {
            return $err;
        }

        $branchId = (int) ($this->request->getGet('branch_id') ?? 0);
        if ($scope['branch_locked'] && $scope['forced_branch'] > 0) {
            $branchId = $scope['forced_branch'];
        }
        $empId    = (int) ($this->request->getGet('employee_id') ?? 0);
        $fromDate = trim((string) ($this->request->getGet('from_date') ?? date('Y-m-01')));
        $toDate   = trim((string) ($this->request->getGet('to_date') ?? date('Y-m-t')));

        $rows = $this->attendanceModel->getDateWiseReport($branchId ?: null, $empId ?: null, $fromDate, $toDate);

        $trs = '';
        foreach ($rows as $r) {
            $workMin = 0;
            if (!empty($r['check_in_time'])) {
                $endTs   = !empty($r['check_out_time']) ? strtotime($r['check_out_time']) : time();
                $workMin = max(0, (int) round(($endTs - strtotime($r['check_in_time'])) / 60));
            }
            $name  = esc(trim(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? '')));
            $ci    = $r['check_in_time'] ? date('d M Y H:i', strtotime($r['check_in_time'])) : '—';
            $co    = $r['check_out_time'] ? date('d M Y H:i', strtotime($r['check_out_time'])) : 'Checked In';
            $hours = $this->formatDurationMinutes($workMin);
            $dist  = number_format((float) ($r['total_distance_km'] ?? 0), 2) . ' km';
            $stops = (int) ($r['stop_count'] ?? 0);
            $trs  .= "<tr>
                <td>" . esc($r['date']) . "</td>
                <td>" . esc($r['employee_code']) . "</td>
                <td>{$name}</td>
                <td>" . esc($r['branch_name'] ?? '—') . "</td>
                <td>{$ci}</td>
                <td>{$co}</td>
                <td>{$hours}</td>
                <td>{$dist}</td>
                <td style='text-align:center;'>{$stops}</td>
            </tr>";
        }
        if ($trs === '') {
            $trs = "<tr><td colspan='9' style='text-align:center;color:#64748b;padding:16px;'>No route tracking records found for selected period.</td></tr>";
        }

        $html = "<!DOCTYPE html><html><head><meta charset='UTF-8'><style>
            body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
            h2 { margin: 0 0 4px 0; color: #0b3d2e; }
            p { margin: 0 0 14px 0; color: #64748b; }
            table { width: 100%; border-collapse: collapse; }
            th { background: #0b3d2e; color: #ffffff; padding: 7px 6px; text-align: left; font-size: 10px; text-transform: uppercase; }
            td { border-bottom: 1px solid #e2e8f0; padding: 6px; font-size: 10.5px; }
        </style></head><body>
            <h2>" . esc(getCompanyName()) . " — B2B Employee Route Tracking Report</h2>
            <p>Period: " . esc($fromDate) . " to " . esc($toDate) . "</p>
            <table>
                <thead>
                    <tr>
                        <th>Date</th><th>Emp ID</th><th>Employee</th><th>Branch</th>
                        <th>Check-In</th><th>Check-Out</th><th>Hours</th><th>Distance</th><th>Stops</th>
                    </tr>
                </thead>
                <tbody>{$trs}</tbody>
            </table>
        </body></html>";

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = 'B2B_Route_Report_' . date('Ymd_His') . '.pdf';
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }
}
