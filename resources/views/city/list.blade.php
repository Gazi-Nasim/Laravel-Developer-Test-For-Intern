@extends('admin.app')
@section('content')
    <div class="dashboard__body">
        <div class="dashboard__inner">
            <div class="dashboard__inner__item dashboard__card bg__white padding-20 radius-10">
                <h4 class="dashboard__inner__item__header__title">Latest Order</h4>
                <!-- Table Design One -->
                <div class="tableStyle_one mt-4">
                    <div class="table_wrapper">
                        <!-- Table -->
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <table>
                            <thead>
                                <tr>
                                    <th>City Name</th>
                                    <th>State Name</th>
                                    <th>Country Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $tData)
                                    <tr>
                                        <td>{{ $tData->name ?? '' }}</td>
                                        <td>{{ $tData->state_name ?? '' }}</td>
                                        <td>{{ $tData->country_name ?? '' }}</td>
                                        {{-- <td>
                                            <!-- DropDown -->
                                            <div class="dropdown custom__dropdown">
                                                <button class="dropdown-toggle show" type="button" id="dropdownMenuButton1"
                                                    data-bs-toggle="dropdown" aria-expanded="true">
                                                    <i class="las la-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end hide"
                                                    aria-labelledby="dropdownMenuButton1" data-popper-placement="bottom-end"
                                                    style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(-26px, 34px);">
                                                    <li><a class="dropdown-item"
                                                            href="{{ route('city.edit', $tData->id) }}">Edit</a></li>
                                                    <li>
                                                        <form action="{{ route('city.destroy', $tData->id) }}"
                                                            class="dropdown-item" method="POST">
                                                            @method('delete')
                                                            @csrf
                                                            <button class="btn-xs"
                                                                onclick="return confirm('Are you sure?')">Delete</button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td> --}}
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
    </div>
@endsection
