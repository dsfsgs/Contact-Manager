@extends(backpack_view('blank'))

@php

        $widgets['before_content'][] = [
            'type'       => 'card',
            'class'      => 'card mb-3',
            'wrapper'    => ['class' => 'col-md-3'],
            'content'    => [
                'header' => 'Total Contacts',
                'body'   => \App\Models\Contact::count(),
            ],
        ];

@endphp

@section('content')
@endsection
