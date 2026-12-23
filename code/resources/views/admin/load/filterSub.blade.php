<option value="">Show all</option>
@if(isset($data))
    @foreach($data as $dt)
        <option value="{{$dt->id}}">{{$dt->title}}--{{$dt->id}}</option>
    @endforeach
@endif