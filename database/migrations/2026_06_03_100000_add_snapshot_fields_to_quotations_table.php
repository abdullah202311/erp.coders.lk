<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $addProjectTitle = ! Schema::hasColumn('quotations', 'project_title');
        $addProjectDescription = ! Schema::hasColumn('quotations', 'project_description');
        $addTechnologiesSummary = ! Schema::hasColumn('quotations', 'technologies_summary');

        if (! $addProjectTitle && ! $addProjectDescription && ! $addTechnologiesSummary) {
            return;
        }

        Schema::table('quotations', function (Blueprint $table) use ($addProjectTitle, $addProjectDescription, $addTechnologiesSummary) {
            if ($addProjectTitle) {
                $table->string('project_title')->nullable()->after('status');
            }

            if ($addProjectDescription) {
                $table->longText('project_description')->nullable()->after($addProjectTitle ? 'project_title' : 'status');
            }

            if ($addTechnologiesSummary) {
                $table->text('technologies_summary')->nullable()->after($addProjectDescription ? 'project_description' : ($addProjectTitle ? 'project_title' : 'status'));
            }
        });
    }

    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $dropColumns = [];

            if (Schema::hasColumn('quotations', 'technologies_summary')) {
                $dropColumns[] = 'technologies_summary';
            }

            if (Schema::hasColumn('quotations', 'project_description')) {
                $dropColumns[] = 'project_description';
            }

            if (Schema::hasColumn('quotations', 'project_title')) {
                $dropColumns[] = 'project_title';
            }

            if ($dropColumns !== []) {
                $table->dropColumn($dropColumns);
            }
        });
    }
};
