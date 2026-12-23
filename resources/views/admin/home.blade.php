@extends('admin.main')

@section('content')
    <div class="card-body">
        <div class="row">
            @foreach($stats as $stat)
                <div class="col-lg-3 col-6">
                    <div class="small-box {{ $stat['color'] }}">
                        <div class="inner">
                            <h3>{{ $stat['count'] }}</h3>
                            <p>{{ $stat['label'] }}</p>
                        </div>
                        <div class="icon"><i class="fas {{ $stat['icon'] }}"></i></div>
                        <a href="{{ $stat['url'] }}" class="small-box-footer">
                            View <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
