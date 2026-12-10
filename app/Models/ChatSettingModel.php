<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatSettingModel extends Model
{
    protected $table            = 'chat_settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'chat_enabled',
        'allow_cross_branch_direct',
        'max_file_size_mb',
        'allowed_file_types',
        'auto_delete_days',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public const DEFAULT_EXTENSIONS = 'jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx';

    public function getSettings(): array
    {
        ConversationModel::ensureTablesExist();
        $row = $this->orderBy('id', 'ASC')->first();
        if (!$row) {
            $id = $this->insert([
                'chat_enabled'              => 1,
                'allow_cross_branch_direct' => 0,
                'max_file_size_mb'          => 10,
                'allowed_file_types'        => self::DEFAULT_EXTENSIONS,
                'auto_delete_days'          => null,
            ]);
            $row = $this->find($id);
        }

        return [
            'id'                        => (int) ($row['id'] ?? 1),
            'chat_enabled'              => (int) ($row['chat_enabled'] ?? 1) === 1,
            'allow_cross_branch_direct' => (int) ($row['allow_cross_branch_direct'] ?? 0) === 1,
            'max_file_size_mb'          => max(1, min(100, (int) ($row['max_file_size_mb'] ?? 10))),
            'allowed_file_types'        => trim((string) ($row['allowed_file_types'] ?? self::DEFAULT_EXTENSIONS)) ?: self::DEFAULT_EXTENSIONS,
            'auto_delete_days'          => !empty($row['auto_delete_days']) ? (int) $row['auto_delete_days'] : null,
        ];
    }

    public function getAllowedExtensions(?array $settings = null): array
    {
        $settings = $settings ?? $this->getSettings();
        $raw = strtolower((string) ($settings['allowed_file_types'] ?? self::DEFAULT_EXTENSIONS));
        $parts = array_filter(array_map(static fn ($e) => ltrim(trim($e), '.'), explode(',', $raw)));
        return !empty($parts) ? array_values(array_unique($parts)) : explode(',', self::DEFAULT_EXTENSIONS);
    }

    public function saveSettings(array $input, int $updatedBy): array
    {
        $current = $this->getSettings();
        $allowedRaw = trim((string) ($input['allowed_file_types'] ?? $current['allowed_file_types']));
        $exts = array_filter(array_map(static fn ($e) => preg_replace('/[^a-z0-9]/', '', strtolower(trim($e))), explode(',', $allowedRaw)));
        $cleanAllowed = !empty($exts) ? implode(',', array_unique($exts)) : self::DEFAULT_EXTENSIONS;

        $maxMb = isset($input['max_file_size_mb']) ? (int) $input['max_file_size_mb'] : $current['max_file_size_mb'];
        $maxMb = max(1, min(50, $maxMb));

        $autoDelete = $input['auto_delete_days'] ?? null;
        $autoDeleteDays = ($autoDelete !== null && $autoDelete !== '' && (int) $autoDelete > 0) ? (int) $autoDelete : null;

        $payload = [
            'chat_enabled'              => !empty($input['chat_enabled']) ? 1 : 0,
            'allow_cross_branch_direct' => !empty($input['allow_cross_branch_direct']) ? 1 : 0,
            'max_file_size_mb'          => $maxMb,
            'allowed_file_types'        => $cleanAllowed,
            'auto_delete_days'          => $autoDeleteDays,
            'updated_by'                => $updatedBy,
        ];

        $this->update($current['id'], $payload);
        return $this->getSettings();
    }
}
