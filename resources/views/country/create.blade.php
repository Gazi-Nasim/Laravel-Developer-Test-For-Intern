@extends('admin.app')
@section('content')
    <div class="dashboard__card bg__white padding-20 radius-10">
        <div class="dashboard__card__header">
            <h4 class="dashboard__card__header__title">Horizontal Input</h4>
        </div>
        <div class="dashboard__card__inner mt-4">
            <div class="form__input" id="SubmitForm">
                {{-- <form action="{{ route('country.store') }}" method="post" class="form " id="form" enctype="multipart/form-data" onclick="submitForm()"> --}}
                <form action="#" class="form" enctype="multipart/form-data">
                    <div class="form__input__flex">
                        <div class="form__input__single">
                            <label for="nameInput" class="form__input__single__label">Country Name</label>
                            <input type="text" id="nameInput" name="name" class="form__control radius-5"
                                placeholder="Country Name...">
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
                    <!-- Table -->
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="alert alert-success d-none"></div>
                    <table>
                        <thead>
                            <tr>
                                <th>Country Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="tbody">
                            @foreach ($data as $tData)
                                <tr>
                                    <td>{{ $tData->name ?? '' }}</td>
                                    <td>
                                        <!-- DropDown -->
                                        <div class="dropdown custom__dropdown">
                                            <button class="dropdown-toggle show" type="button" id="dropdownMenuButton1"
                                                data-bs-toggle="dropdown" aria-expanded="true">
                                                <i class="las la-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end hide"
                                                aria-labelledby="dropdownMenuButton1" data-popper-placement="bottom-end"
                                                style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(-26px, 34px);">
                                                <li>
                                                    <a class="dropdown-item editItem" data-id="{{ $tData->id }}"
                                                        href="{{ route('country.edit', $tData->id) }}">Edit</a>
                                                </li>
                                                <li>
                                                    <form action="{{ route('country.destroy', $tData->id) }}"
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
                    <div class="mt-3">
                        {!! $data->links('pagination::bootstrap-5') !!}
                    </div>
                </div>
            </div>
            <!-- End-of Table one -->
        </div>
    </div>

@section('footer_script')
    <script>
        $(document).ready(function() {
            $('#storeData').on('click', submitForm);
            $('#updateData').on('click', updateData);
            $('#tbody').on('click', '.editItem', editData)
            $('#tbody').on('click', '.deleteData', deleteData)

            function validateForm() {
                var name = $('#nameInput').val();
                if (name == '') {
                    alert('Please enter country name');
                    return false;
                }
                return true;
            }

            function deleteData(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = "{{ route('country.destroy', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        if (data.message) {
                            $('#nameInput').val('');
                            $('#nameInput').focus();

                        }
                        $('.alert-success').removeClass('d-none');
                        $('.alert-success').html(data.message);
                        setTimeout(() => {
                            $('.alert-success').html('');
                            $('.alert-success').addClass('d-none');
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
                if (!validateForm()) {
                    return;
                }
                var name = $('#nameInput').val();
                $.ajax({
                    url: "{{ route('country.store') }}",
                    type: "POST",
                    data: {
                        name: name,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        console.log(data);
                        if (data.message) {
                            $('#nameInput').val('');
                            $('#nameInput').focus();
                        }

                        $('.alert-success').removeClass('d-none');
                        $('.alert-success').html(data.message);
                        setTimeout(() => {
                            $('.alert-success').html('');
                            $('.alert-success').addClass('d-none');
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
                    url: "{{ route('country.index') }}?page=" + page,
                    type: "GET",
                    success: function(response) {
                        var data = response.data;
                        var trs = ``;
                        for (let i = 0; i < data.length; i++) {
                            trs += `
                                <tr>
                                    <td>${data[i].name}</td>
                                    <td>
                                        <!-- DropDown -->
                                        <div class="dropdown custom__dropdown">
                                            <button class="dropdown-toggle show" type="button" id="dropdownMenuButton${data[i].id}"
                                                data-bs-toggle="dropdown" aria-expanded="true">
                                                <i class="las la-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end hide"
                                                aria-labelledby="dropdownMenuButton${data[i].id}">
                                                <li>
                                                    <a class="dropdown-item editItem" href="/country/${data[i].id}/edit" data-id="${data[i].id}">Edit</a>
                                                </li>
                                                <li>
                                                    <form action="/country/${data[i].id}" method="POST" class="dropdown-item deleteData" data-id="${data[i].id}">
                                                        <input type="hidden" name="_method" value="DELETE">
                                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                        <button class="btn-xs" onclick="return confirm('Are you sure?')" data-id="${data[i].id}">Delete</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr> `;
                        };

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
                var url = "{{ route('country.edit', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    type: "GET",
                    success: function(data) {
                        var form = `
                        <form action="#" class="form" enctype="multipart/form-data">
                            <div class="form__input__flex">
                                <div class="form__input__single">
                                    <label for="nameInput" class="form__input__single__label">Country Name</label>
                                    <input type="text" id="nameInputUp" name="name" value="${data.name}"  class="form__control radius-5"
                                        placeholder="Country Name...">
                                </div>
                                <div class="form__input__single mt-3" style="margin-top:0">
                                    <input type="button" id="updateData" data-id="${data.id}" value="Update" class="form__control radius-5">
                                </div>
                            </div>
                        </form>
                        `;
                        $("#SubmitForm").html(form);
                        // Focus with a slight delay to ensure rendering
                        setTimeout(() => {
                            $('#nameInputUp').focus();
                        }, 50);
                        // Re-bind the update event
                        $('#updateData').on('click', updateData);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                        alert("Something went wrong!");
                    }
                })
            }

            function updateData(event) {
                event.preventDefault();
                var id = $(this).data('id');
                var name = $('#nameInputUp').val();
                validateForm();
                var url = "{{ route('country.update', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    type: "PUT",
                    data: {
                        name: name,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        $('.alert-success').removeClass('d-none');
                        $('.alert-success').html(data.message);
                        setTimeout(() => {
                            $('.alert-success').html('');
                            $('.alert-success').addClass('d-none');
                        }, 4000);
                        getData();
                    },
                    error: function(xhr, status, error) {
                        alert("Something went wrong!");
                    }
                });
            }

        })
    </script>
@endsection
@endsection
