@extends('layouts.admin')

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Order Tracking</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="{{ route('admin.index') }}">
                        <div class="text-tiny">Dashboard</div>
                    </a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Order Tracking</div>
                </li>
            </ul>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-20">
                {{ session('success') }}
            </div>
        @endif

        <div class="wg-box">
            <div class="flex items-center justify-between gap10 flex-wrap">
                <div class="wg-filter flex-grow">
                    <form class="form-search" method="GET" action="{{ url()->current() }}">
                        <fieldset class="name">
                            <input type="text" placeholder="Search order id, name, or tracking number..."
                                class="" name="search" tabindex="2" value="{{ request('search') }}">
                        </fieldset>
                        <div class="button-submit">
                            <button class="" type="submit"><i class="icon-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-bordered" style="table-layout: auto; width: 100%;">
                    <thead>
                        <tr>
                            <th style="width:70px">No</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Phone</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Courier</th>
                            <th class="text-center">Tracking Number</th>
                            <th class="text-center">Expedition Link</th>
                            <th class="text-center">Save</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $courierUrls = [
                                'jne' => ['name' => 'JNE', 'url' => 'https://www.jne.co.id/tracking-trace'],
                                'jnt' => ['name' => 'J&T Express', 'url' => 'https://www.jet.co.id/track'],
                                'sicepat' => ['name' => 'SiCepat', 'url' => 'https://www.sicepat.com/checkAwb'],
                                'pos' => ['name' => 'Pos Indonesia', 'url' => 'https://www.posindonesia.co.id/id/tracking'],
                            ];
                        @endphp

                        @foreach ($orders as $order)
                        @php
                            $selectedCourier = $courierUrls[$order->courier] ?? null;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $order->id }}</td>
                            <td class="text-center">{{ $order->name }}</td>
                            <td class="text-center">{{ $order->phone }}</td>
                            <td class="text-center">
                                @if($order->status == 'delivered')
                                    <span class="badge bg-success">Delivered</span>
                                @elseif($order->status == 'canceled')
                                    <span class="badge bg-danger">Canceled</span>
                                @else
                                    <span class="badge bg-warning">Ordered</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <select name="courier" form="tracking-form-{{ $order->id }}" class="form-select form-select-sm">
                                    <option value="">-- Select Courier --</option>
                                    @foreach ($courierUrls as $code => $info)
                                        <option value="{{ $code }}" {{ $order->courier == $code ? 'selected' : '' }}>
                                            {{ $info['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="text-center">
                                <input type="text"
                                    name="tracking_number"
                                    form="tracking-form-{{ $order->id }}"
                                    value="{{ $order->tracking_number }}"
                                    placeholder="Input tracking number"
                                    class="form-control form-control-sm">
                            </td>
                            <td class="text-center">
                                @if($order->tracking_number && $selectedCourier)
                                    <a href="{{ $selectedCourier['url'] }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-sm btn-outline-primary">
                                        Track ({{ $selectedCourier['name'] }})
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form id="tracking-form-{{ $order->id }}"
                                      action="{{ route('admin.order.tracking.update', ['order_id' => $order->id]) }}"
                                      method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divider"></div>
            <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection