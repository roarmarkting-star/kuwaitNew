@if($results)
    @foreach($results as $result)
        <option value="{{$result->id}}">{{$result->name_ar}}</option>
    @endforeach
@endif
