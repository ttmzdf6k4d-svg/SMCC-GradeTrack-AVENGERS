@extends('layouts.app')
@section('title','My Grade Sheets') @section('heading','My Grade Sheets')
@section('content')
<div class="card stat-card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Sheet #</th><th>Quarter</th><th>Section</th><th>Subject</th><th>Academic Year</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($sheets as $sheet)<tr><td>{{ $sheet->id }}</td><td>{{ $sheet->quarter }}</td><td>{{ $sheet->section_id }}</td><td>{{ $sheet->subject_id }}</td><td>{{ $sheet->academic_year_id }}</td><td><span class="badge text-bg-secondary">{{ $sheet->status }}</span></td><td><a href="{{ route('grades.show',$sheet) }}">Open</a></td></tr>
@empty<tr><td colspan="7" class="text-center text-secondary py-4">No grade sheets assigned yet.</td></tr>@endforelse
</tbody></table></div>{{ $sheets->links() }}</div>
@endsection
