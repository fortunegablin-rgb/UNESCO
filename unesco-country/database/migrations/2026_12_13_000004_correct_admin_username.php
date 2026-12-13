<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::table('users')->where('username', 'admin')->exists()) {
            DB::table('users')->where('username', 'admi')->where('is_admin', true)->update(['username' => 'admin']);
        }
    }

    public function down(): void
    {
        // Keep the corrected account name when rolling back schema changes.
    }
};
