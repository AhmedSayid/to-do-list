@extends('layouts.app')
@section('title', 'نظرة عامة')
@section('content')
@php
    $total = $projects->sum('tasks_count'); $completed = $projects->sum('done_count'); $active = $projects->sum('active_count');
    $percent = $total ? round($completed / $total * 100) : 0;
    $priorities = ['high' => 'أولوية مرتفعة', 'medium' => 'أولوية متوسطة', 'low' => 'أولوية منخفضة'];
@endphp
<section class="page-heading"><div><div class="eyebrow"><span></span>خلّي يومك مميّز</div><h1>أهلًا، {{ explode(' ', Auth::user()->name)[0] }} <span class="hello-wave">✳</span></h1><p>أفكارك أوضح. خطواتك أهدى. وإنجازك أقرب.</p></div><button class="button primary" data-open="project-dialog"><x-workspace-icon name="plus" />مشروع جديد</button></section>
<section class="overview-grid" aria-label="ملخص مساحة العمل">
    <div class="focus-banner"><div class="focus-copy"><span class="section-kicker">مساحة أقل زحمة، ذهن أكثر صفاءً</span><h2>كل إنجاز كبير،<br>بيبدأ بخطوة <span>صغيرة.</span></h2><p>رتّب أفكارك، اختار مشروعك، وابدأ أول خطوة.</p><a href="#projects" class="text-link">خلّينا نبدأ <x-workspace-icon name="arrow" /></a></div><div class="focus-art" aria-hidden="true"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="art-star">✳</div><div class="floating-note note-one"><span class="art-checkbox checked">✓</span><span>فكرة تتحوّل لإنجاز<span class="art-line"></span></span></div><div class="floating-note note-two"><span class="art-checkbox"></span><span>خطوة واحدة كل يوم<span class="art-line short"></span></span></div><span class="art-dot dot-one"></span><span class="art-dot dot-two"></span><span class="art-plus">+</span></div></div>
    <div class="progress-summary"><div class="summary-head"><span>إنجازك حتى الآن</span><x-workspace-icon name="spark" /></div><div class="progress-ring" style="--progress:{{ $percent }}"><div><strong>{{ $percent }}<small>%</small></strong><span>من المهام مكتملة</span></div></div><p><strong>{{ $completed }}</strong> مهمة خلصت. كل خطوة بتفرق.</p></div>
</section>
<section class="stats-grid" aria-label="إحصائيات المشاريع والمهام">
@foreach([['folder','كل المشاريع',$projects->count(),'مشروع لأفكارك','neutral'],['list','إجمالي المهام',$total,'خطوة نحو أهدافك','violet'],['clock','قيد التنفيذ',$active,'حافظ على تركيزك','amber'],['check','مهام مكتملة',$completed,'تستاهل لحظة فخر','green']] as [$icon,$label,$value,$note,$tone])
<div class="stat-card"><div><span>{{ $label }}</span><strong>{{ $value }}</strong><small>{{ $note }}</small></div><span class="stat-icon {{ $tone }}"><x-workspace-icon :name="$icon" /></span></div>
@endforeach
</section>
<section id="projects" class="projects-section"><div class="section-heading"><div><h2>مشاريعك <span class="count-pill" data-project-count>{{ $projects->count() }}</span></h2><p>لكل فكرة مساحة. ولكل مشروع خطوته الجاية.</p></div><div class="section-tools"><label class="search-box"><x-workspace-icon name="search" /><input type="search" id="project-search" placeholder="ابحث عن مشروع…" aria-label="البحث في المشاريع"><kbd>/</kbd></label><select id="project-filter" aria-label="فلترة المشاريع"><option value="all">كل المشاريع</option><option value="high">أولوية مرتفعة</option><option value="medium">أولوية متوسطة</option><option value="low">أولوية منخفضة</option><option value="completed">المكتملة</option></select></div></div>
<p class="reorder-hint">اسحب من علامة ⠿ لترتيب المشاريع، أو استخدم السهمين. نفس الترتيب بيتحفظ في القائمة الجانبية.</p><div class="project-grid" data-project-sort="dashboard" data-reorder-url="{{ route('projects.reorder') }}">
@foreach($projects as $p)
@php $ratio = $p->tasks_count ? round($p->done_count / $p->tasks_count * 100) : 0; @endphp
<article class="project-card" draggable="true" data-project-id="{{ $p->id }}" data-project-card data-name="{{ $p->name }}" data-priority="{{ $p->priority }}" data-completed="{{ $p->tasks_count > 0 && $ratio === 100 ? 'true' : 'false' }}" style="--project-color:{{ $p->color }}">
    <div class="project-card-top">@include('partials.project-order-controls')<span class="project-emblem"><x-workspace-icon name="folder" /></span><span class="priority {{ $p->priority }}"><span></span>{{ $priorities[$p->priority] }}</span><button class="icon-button subtle-delete" data-delete="{{ route('projects.destroy', $p) }}" data-delete-kind="project" aria-label="حذف مشروع {{ $p->name }}"><x-workspace-icon name="trash" /></button></div>
    <a href="{{ route('projects.show', $p) }}" class="project-title"><h3>{{ $p->name }}</h3><x-workspace-icon name="arrow" /></a>
    <div class="project-status">{{ $ratio === 100 ? 'كل الخطوات اكتملت. أحسنت!' : ($p->active_count ? $p->active_count.' مهام قيد التنفيذ' : 'مساحة جاهزة لخطوتك القادمة') }}</div>
    <div class="progress-label"><span>تقدّم المشروع</span><strong>{{ $ratio }}%</strong></div><div class="progress-bar" role="progressbar" aria-label="تقدم {{ $p->name }}" aria-valuenow="{{ $ratio }}" aria-valuemin="0" aria-valuemax="100"><span style="width:{{ $ratio }}%"></span></div>
    <div class="project-card-footer"><span><x-workspace-icon name="check" />{{ $p->done_count }} / {{ $p->tasks_count }} مهام</span><span>{{ $p->created_at->format('d M') }}</span></div>
</article>
@endforeach
<button class="new-project-card" data-open="project-dialog"><span><x-workspace-icon name="plus" /></span><strong>فكرتك الجاية تبدأ هنا</strong><small>أنشئ مشروعًا جديدًا</small></button>
</div><div class="empty-state" id="project-empty" hidden><x-workspace-icon name="search" /><h3>مفيش مشاريع بالاختيار ده</h3><p>جرّب اسم تاني أو غيّر الفلتر.</p></div>
</section>
@endsection
