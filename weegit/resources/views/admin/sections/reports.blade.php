@extends('admin.admin_sidebar')

@section('content')
<a href="{{ url('/admin/dashboard')}}" class="fas fa-arrow-left mr-2"> back</a>
<a href="{{ route('admin.reports.found')}}">Create Found Report</a><br>
<a href="{{ route('admin.reports.items')}}">Create Claim Report</a>

@endsection