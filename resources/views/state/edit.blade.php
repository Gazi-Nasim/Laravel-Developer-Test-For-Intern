@extends('admin.app')
@section('content')
    <div class="dashboard__card bg__white padding-20 radius-10">
        <div class="dashboard__card__header">
            <h4 class="dashboard__card__header__title">Horizontal Input</h4>
        </div>
        <div class="dashboard__card__inner mt-4">
            <div class="form__input">
                <form action="{{ route('state.update', $data->id) }}" method="post" class="form ">
                    @method('PUT')
                    @csrf
                    <div class="form__input__flex">
                        <Select name="country_id" class="form__input__single">
                            <option class="form group" value="">Select</option>
                            @foreach ($countries as $country)
                                <option class="form group" {{ $data->country_id == $country->id ? 'selected' : '' }} value="{{ $country->id }}">{{ $country->name }}</option>
                            @endforeach
                        </Select>
                        <div class="form__input__single">
                            <label for="nameInput" class="form__input__single__label">Country Name</label>
                            <input type="text" id="nameInput" name="name" value="{{ $data->name }}"
                                class="form__control radius-5" placeholder="Country Name...">
                        </div>

                        <div class="form__input__single mt-3" style="margin-top:0">
                            <input type="submit" value="Save" class="form__control radius-5">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
