<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $prefixes = [
            'jawa-%', 'sunda-%', 'bali-%', 'minang-%', 'batak-%',
            'melayu-%', 'betawi-%', 'palembang-%', 'bugis-%', 'makassar-%', 'lampung-%',
        ];

        DB::table('templates')
            ->where(function ($query) use ($prefixes) {
                foreach ($prefixes as $prefix) {
                    $query->orWhere('slug', 'like', $prefix);
                }
            })
            ->delete();
    }

    public function down(): void
    {
        //
    }
};
