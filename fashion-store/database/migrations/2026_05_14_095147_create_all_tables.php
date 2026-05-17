<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                if (! $this->hasColumn('categories', 'parent_id')) {
                    $table->foreignId('parent_id')->nullable()->after('id')->constrained('categories')->nullOnDelete();
                }

                if (! $this->hasColumn('categories', 'icon')) {
                    $table->string('icon')->nullable()->after('image');
                }

                if (! $this->hasColumn('categories', 'level')) {
                    $table->integer('level')->default(0)->after('icon');
                }

                if (! $this->hasColumn('categories', 'sort_order')) {
                    $table->integer('sort_order')->default(0)->after('level');
                }
            });
        }

        if (Schema::hasTable('carts') && ! $this->hasColumn('carts', 'is_saved_for_later')) {
            Schema::table('carts', function (Blueprint $table) {
                $table->boolean('is_saved_for_later')->default(false)->after('color');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('carts') && $this->hasColumn('carts', 'is_saved_for_later')) {
            Schema::table('carts', function (Blueprint $table) {
                $table->dropColumn('is_saved_for_later');
            });
        }

        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                foreach (['parent_id', 'icon', 'level', 'sort_order'] as $column) {
                    if ($this->hasColumn('categories', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }

    private function hasColumn(string $table, string $column): bool
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            $tableName = str_replace('`', '``', $table);
            $columnName = str_replace("'", "''", $column);

            return count(DB::select("SHOW COLUMNS FROM `{$tableName}` LIKE '{$columnName}'")) > 0;
        }

        if ($driver === 'sqlite') {
            return collect(DB::select("PRAGMA table_info({$table})"))
                ->contains(fn ($info) => $info->name === $column);
        }

        return Schema::hasColumn($table, $column);
    }
};
