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
                                    <th>Country Name</th>
                                    <th>State Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $tData)
                                    <tr>
                                        <td>{{ $tData->country_name ?? ''  }}</td>
                                        <td>{{ $tData->name ?? '' }}</td>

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
