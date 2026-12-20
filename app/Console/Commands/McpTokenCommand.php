<?php

namespace App\Console\Commands;

use App\Models\McpToken;
use App\Models\User;
use Illuminate\Console\Command;

class McpTokenCommand extends Command
{
    protected $signature = 'mcp:token
        {email? : Email admin pemilik token}
        {--name=Claude : Nama token, mis. perangkat atau aplikasi}
        {--list : Tampilkan token yang ada}
        {--revoke= : Hapus token berdasarkan ID}';

    protected $description = 'Buat, lihat, atau cabut token akses server MCP kelola produk';

    public function handle(): int
    {
        if ($this->option('list')) {
            $this->table(['ID', 'Admin', 'Nama', 'Dibuat', 'Terakhir dipakai'], McpToken::with('user')->get()->map(fn ($t) => [
                $t->id, $t->user?->email, $t->name, $t->created_at, $t->last_used_at ?? '-',
            ]));

            return self::SUCCESS;
        }

        if ($id = $this->option('revoke')) {
            $deleted = McpToken::whereKey($id)->delete();
            $this->info($deleted ? "Token {$id} dicabut." : "Token {$id} tidak ditemukan.");

            return $deleted ? self::SUCCESS : self::FAILURE;
        }

        $user = User::where('email', (string) $this->argument('email'))->first();
        if (! $user || ! $user->is_admin) {
            $this->error('Email tidak ditemukan atau bukan admin.');

            return self::FAILURE;
        }

        [, $plain] = McpToken::issue($user, (string) $this->option('name'));
        $this->line($plain);

        return self::SUCCESS;
    }
}
