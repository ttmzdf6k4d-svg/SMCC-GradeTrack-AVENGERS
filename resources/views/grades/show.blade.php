@extends('layouts.app')
@section('title','Grade Sheet') @section('heading','Grade Sheet #'.$gradeSheet->id)
@section('content')
<div class="card stat-card p-4"><div class="d-flex justify-content-between"><h5>Quarter {{ $gradeSheet->quarter }}</h5><span class="badge text-bg-info">{{ $gradeSheet->status }}</span></div><p class="muted">Subject ID: {{ $gradeSheet->subject_id }} · Section ID: {{ $gradeSheet->section_id }} · Academic Year ID: {{ $gradeSheet->academic_year_id }}</p>
@if($gradeSheet->review_remarks)<div class="alert alert-warning"><strong>Reviewer remarks:</strong> {{ $gradeSheet->review_remarks }}</div>@endif
<p class="mb-0">Grade-entry grid and policy-driven calculation interface will be implemented in the next milestone. This record is accessible only to its assigned teacher on these routes.</p></div>
@endsection
