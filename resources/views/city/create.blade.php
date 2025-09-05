@extends('admin.app')
@section('content')
    <div class="dashboard__card bg__white padding-20 radius-10">
        <div class="dashboard__card__header">
            <h4 class="dashboard__card__header__title">Horizontal Input</h4>
        </div>
        <div class="dashboard__card__inner mt-4">
            <div class="form__input" id="SubmitForm">
                <form action="#" class="form" enctype="multipart/form-data">
                    <div class="form__input__flex">
                        <div class="form__input__single">
                            <label for="nameInput" class="form__input__single__label">City Name</label>
                            <input type="text" id="nameInput" name="name" class="form__control radius-5"
                                placeholder="City Name...">
                        </div>

                        <div class="form__input__single">
                            <label for="state" class="form__input__single__label">State</label>
                            <select name="state_id" class="form-select" id="state">
                                <option value="">Open this select menu</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}">{{ $state->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form__input__single mt-3" style="margin-top:0">
                            <input type="button" id="storeData" value="Save" class="form__control radius-5">
                        </div>
                    </div>
                </form>
            </div>
            <!-- Table Design One -->
            <div class="tableStyle_one mt-4">
                <div class="table_wrapper">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="alert alert-success d-none"></div>
                    <table id="myTable" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>City Name</th>
                                <th>State Name</th>
                                <th>Country Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="tbody">
                            @foreach ($data as $tData)
                                <tr>
                                    <td>{{ $tData->name ?? '' }}</td>
                                    <td>{{ $tData->state_name ?? '' }}</td>
                                    <td>{{ $tData->country_name ?? '' }}</td>
                                    <td>
                                        <div class="dropdown custom__dropdown">
                                            <button class="dropdown-toggle show" type="button" id="dropdownMenuButton1"
                                                data-bs-toggle="dropdown" aria-expanded="true">
                                                <i class="las la-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end hide"
                                                aria-labelledby="dropdownMenuButton1">
                                                <li>
                                                    <a class="dropdown-item editItem" data-id="{{ $tData->id }}"
                                                        state-id="{{ $tData->state_id }}"
                                                        href="{{ route('city.edit', $tData->id) }}">Edit</a>
                                                </li>
                                                <li>
                                                    <form action="{{ route('city.destroy', $tData->id) }}"
                                                        class="dropdown-item deleteData" method="POST"
                                                        data-id="{{ $tData->id }}">
                                                        @method('delete')
                                                        @csrf
                                                        <button class="btn-xs"
                                                            onclick="return confirm('Are you sure?')">Delete</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{-- Pagination links --}}
                    <div class="mt-3">
                        {!! $data->links('pagination::bootstrap-5') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

@section('footer_script')
    <script>
        $(document).ready(function() {

            // Bind events
            $('#storeData').on('click', submitForm);
            $('#tbody').on('click', '.editItem', editData);
            $('#tbody').on('click', '.deleteData', deleteData);

            function validateForm() {
                var name = $('#nameInput').val();
                var state = $('#state').val();
                if (name == '') {
                    alert('Please enter City name');
                    return false;
                }
                if (state == '') {
                    alert('Please select a State');
                    return false;
                }
                return true;
            }

            function validateUpdateForm() {
                var name = $('#nameInputUp').val();
                var state = $('#countryUp').val();
                if (name == '') {
                    alert('Please enter City name');
                    return false;
                }
                if (state == '') {
                    alert('Please select a State');
                    return false;
                }
                return true;
            }

            function deleteData(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = "{{ route('city.destroy', ':id') }}".replace(':id', id);

                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        $('.alert-success').removeClass('d-none').html(data.message);
                        setTimeout(() => {
                            $('.alert-success').addClass('d-none').html('');
                        }, 4000);
                        getData();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                        alert("Something went wrong!");
                    }
                });
            }

            function submitForm(event) {
                event.preventDefault();
                if (!validateForm()) return;

                var name = $('#nameInput').val();
                var state_id = $('#state').val();

                $.ajax({
                    url: "{{ route('city.store') }}",
                    type: "POST",
                    data: {
                        name: name,
                        state_id: state_id,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        $('#nameInput').val('').focus();
                        $('.alert-success').removeClass('d-none').html(data.message);
                        setTimeout(() => {
                            $('.alert-success').addClass('d-none').html('');
                        }, 4000);
                        getData();
                    },
                    error: function(xhr, status, error) {
                        alert("Something went wrong!");
                    }
                });
            }

            function getData(page = 1) {

                $.ajax({
                    url: "{{ route('city.index') }}?page=" + page,
                    type: "GET",
                    success: function(response) {
                        var data = response.data;
                        console.log(data);
                        // $('#tableData').html(data);
                        var trs = ``;
                        for (let i = 0; i < data.length; i++) {
                            trs += `
                            <tr>
                                <td>${data[i].name}</td>
                                <td>${data[i].state_name}</td>
                                <td>${data[i].country_name}</td>
                                <td>
                                    <div class="dropdown custom__dropdown">
                                        <button class="dropdown-toggle show" type="button" id="dropdownMenuButton${data[i].id}"
                                            data-bs-toggle="dropdown" aria-expanded="true">
                                            <i class="las la-ellipsis-h"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end hide"
                                            aria-labelledby="dropdownMenuButton${data[i].id}">
                                            <li>
                                                <a class="dropdown-item editItem" href="/city/${data[i].id}/edit" state-id="${data[i].state_id}" data-id="${data[i].id}">Edit</a>
                                            </li>
                                            <li>
                                                <form action="/city/${data[i].id}" method="POST" class="dropdown-item deleteData" data-id="${data[i].id}">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <button class="btn-xs" onclick="return confirm('Are you sure?')" data-id="${data[i].id}">Delete</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>`;
                        }
                        $('tbody').html(trs);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                        alert("Something went wrong!");
                    }
                });
            }

            function editData(event) {
                event.preventDefault();
                var id = $(this).data('id');
                var state_id = $(this).attr('state-id');
                var states = @json($states);
                var url = "{{ route('city.edit', ':id') }}".replace(':id', id);
                $.ajax({
                    url: url,
                    type: "GET",
                    data: {
                        state_id: state_id,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        var data = response;
                        // Populate form with data
                        var options = `<option value="">Open this select menu</option>`;
                        states.forEach(state => {
                            options +=
                                `<option value="${state.id}" ${data[0].state_id == state.id ? 'selected' : ''}>${state.name}</option>`;
                        });

                        var form = `
                        <form action="#" class="form" enctype="multipart/form-data">
                            <div class="form__input__flex">
                                <div class="form__input__single">
                                    <label for="nameInputUp" class="form__input__single__label">State Name</label>
                                    <input type="text" id="nameInputUp" name="name" value="${data[0].name}" class="form__control radius-5" placeholder="State Name...">
                                </div>
                                <div class="form__input__single">
                                    <label for="countryUp" class="form__input__single__label">Country</label>
                                    <select name="country_id" class="form-select" id="countryUp">
                                        ${options}
                                    </select>
                                </div>
                                <div class="form__input__single mt-3" style="margin-top:0">
                                    <input type="button" id="updateData" data-id="${data[0].id}" value="Update" class="form__control radius-5">
                                </div>
                            </div>
                        </form>
                    `;
                        $("#SubmitForm").html(form);

                        // Re-bind update event
                        $('#updateData').on('click', updateData);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                        alert("Something went wrong!");
                    }
                });
            }

            function updateData(event) {
                event.preventDefault();
                var id = $(this).data('id');
                var name = $('#nameInputUp').val();
                var state_id = $('#countryUp').val();
                if (!validateUpdateForm()) return;
                var url = "{{ route('city.update', ':id') }}".replace(':id', id);
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {
                        name: name,
                        state_id: state_id,
                        _method: "PUT", // Spoof the method
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        $('.alert-success').removeClass('d-none').html(data.message);
                        setTimeout(() => {
                            $('.alert-success').addClass('d-none').html('');
                        }, 4000);
                        getData();
                    },
                    error: function(xhr, status, error) {
                        alert("Something went wrong!");
                    }
                });
            }
        });
    </script>
@endsection
@endsection
