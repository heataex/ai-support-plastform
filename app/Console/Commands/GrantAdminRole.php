<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:grant {email}')]
#[Description('Grant administrator access to an existing account')]
class GrantAdminRole extends Command
{
    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Không tìm thấy tài khoản với địa chỉ email này.');

            return self::FAILURE;
        }

        if ($user->isAdmin()) {
            $this->info('Tài khoản này đã có quyền quản trị.');

            return self::SUCCESS;
        }

        $user->update(['role' => 'admin']);

        $this->info('Đã cấp quyền quản trị cho '.$user->email.'.');

        return self::SUCCESS;
    }
}
