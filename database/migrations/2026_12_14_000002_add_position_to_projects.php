<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', fn (Blueprint $table) => $table->unsignedInteger('position')->default(0)->index());
        foreach (DB::table('projects')->distinct()->pluck('user_id') as $userId) {
            $ids = DB::table('projects')->where('user_id', $userId)->orderByDesc('created_at')->orderByDesc('id')->pluck('id');
            foreach ($ids as $i => $id) DB::table('projects')->where('id', $id)->update(['position'=>$i+1]);
        }
    }
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) { $table->dropIndex(['position']); $table->dropColumn('position'); });
    }
};
