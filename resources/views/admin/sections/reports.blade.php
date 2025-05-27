@extends('admin.admin_sidebar')

@section('content')
<a href="{{ route('admin.reports.found')}}">Create Found Report</a><br>
<a href="{{ route('admin.reports.items')}}">Create Claim Report</a>

@endsection