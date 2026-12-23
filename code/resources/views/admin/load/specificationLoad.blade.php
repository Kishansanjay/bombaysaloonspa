<option value="">--Select Description--</option>
@if(isset($data))
    @foreach($data as $dt)
        <option value="{{$dt->id}}">{{$dt->name}}</option>
    @endforeach
@endif