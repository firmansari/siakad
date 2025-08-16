<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tb_nilai_detail', function (Blueprint $table) {
            $schemaManager = Schema::getConnection()->getDoctrineSchemaManager();
            $indexesFound = $schemaManager->listTableIndexes('tb_nilai_detail');

            if (!array_key_exists('insert_nilai_detail_index', $indexesFound)) {
                $table->index(['nim', 'id_mk', 'id_kls', 'id_smt', 'komponen'], 'insert_nilai_detail_index');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tb_nilai_detail', function (Blueprint $table) {
            $schemaManager = Schema::getConnection()->getDoctrineSchemaManager();
            $indexesFound = $schemaManager->listTableIndexes('tb_nilai_detail');

            if (!array_key_exists('insert_nilai_detail_index', $indexesFound)) {
                $table->dropIndex('insert_nilai_detail_index');
            }
        });
    }
};
