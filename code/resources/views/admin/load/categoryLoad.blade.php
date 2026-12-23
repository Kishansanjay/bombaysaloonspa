<option value="">--Select SubCategory--</option>
@if(isset($data))
    @foreach($data as $dt)
        <option value="{{$dt->id}}">{{$dt->title}}</option>
    @endforeach
@endif