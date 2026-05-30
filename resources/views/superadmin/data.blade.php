@include('admin.login')
{{-- include about view --}}
@include('about', ['myName' => $name])



<h1>this is dkfjakjl</h1>
<p>{{ $message }}</p>
<p>{{ $name }}</p>
<p>{{ rand() }}</p>

@if($name == 'priya')
    <h1>yes</h1>
@else
    <h1>no</h1>
@endif


@for($i=0;$i<=10;$i++)
    <h1>{{$i}}</h1>
@endfor

@foreach($arr as $data)
    <h1>{{ $data }}</h1>
    
@endforeach


