<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $t = config('permission.table_names');
        $c = config('permission.column_names');

        Schema::create($t['permissions'], function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });

        Schema::create($t['roles'], function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });

        Schema::create($t['model_has_permissions'], function (Blueprint $table) use ($t, $c) {
            $table->unsignedBigInteger('permission_id');
            $table->string('model_type');
            $table->unsignedBigInteger($c['model_morph_key']);
            $table->index([$c['model_morph_key'], 'model_type'], 'mhp_model_id_model_type_index');
            $table->foreign('permission_id')->references('id')->on($t['permissions'])->onDelete('cascade');
            $table->primary(['permission_id', $c['model_morph_key'], 'model_type'], 'mhp_permission_model_type_primary');
        });

        Schema::create($t['model_has_roles'], function (Blueprint $table) use ($t, $c) {
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger($c['model_morph_key']);
            $table->index([$c['model_morph_key'], 'model_type'], 'mhr_model_id_model_type_index');
            $table->foreign('role_id')->references('id')->on($t['roles'])->onDelete('cascade');
            $table->primary(['role_id', $c['model_morph_key'], 'model_type'], 'mhr_role_model_type_primary');
        });

        Schema::create($t['role_has_permissions'], function (Blueprint $table) use ($t) {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
            $table->foreign('permission_id')->references('id')->on($t['permissions'])->onDelete('cascade');
            $table->foreign('role_id')->references('id')->on($t['roles'])->onDelete('cascade');
            $table->primary(['permission_id', 'role_id'], 'rhp_permission_id_role_id_primary');
        });

        app('cache')->store(null)->forget(config('permission.cache.key'));
    }

    public function down(): void
    {
        $t = config('permission.table_names');
        Schema::dropIfExists($t['role_has_permissions']);
        Schema::dropIfExists($t['model_has_roles']);
        Schema::dropIfExists($t['model_has_permissions']);
        Schema::dropIfExists($t['roles']);
        Schema::dropIfExists($t['permissions']);
    }
};
