@extends('layout.app')

@section('title', 'All Feedback - Admin')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4 text-primary">Customer Feedback</h2>
    
    @if($feedbacks->count() > 0)
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Rating</th>
                    <th>Category</th>
                    <th>Feedback</th>
                    <th>Recommend</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($feedbacks as $feedback)
                <tr>
                    <td>{{ $feedback->id }}</td>
                    <td>{{ $feedback->name }}</td>
                    <td>{{ $feedback->email }}</td>
                    <td>{{ $feedback->overall_rating }} ⭐</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $feedback->category)) }}</td>
                    <td>{{ Str::limit($feedback->feedback, 50) }}</td>
                    <td>
                        @if($feedback->recommend == 'yes')
                            <span class="badge bg-success">Yes</span>
                        @elseif($feedback->recommend == 'maybe')
                            <span class="badge bg-warning">Maybe</span>
                        @else
                            <span class="badge bg-danger">No</span>
                        @endif
                    </td>
                    <td>{{ $feedback->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="alert alert-info">No feedback received yet.</div>
    @endif
</div>
@endsection