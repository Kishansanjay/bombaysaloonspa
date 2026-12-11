<option>--Select SubCategory--</option>
@foreach($data as $dt)
    <option value="{{$dt->id}}">{{$dt->title}}</option>
@endforeach