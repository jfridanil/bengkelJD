@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4">

    <h5 class="mb-3">Edit Order</h5>

    <form method="POST" action="{{ route('admin.orders.update',$order) }}">
        @csrf
        @method('PUT')

        <table class="table">
            <thead>
                <tr>
                    <th>Sparepart</th>
                    <th>Qty</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <select name="sparepart_id[]" class="form-control">
                            @foreach($spareparts as $s)
                                <option value="{{ $s->id }}"
                                    {{ $item->sparepart_id == $s->id ? 'selected' : '' }}>
                                    {{ $s->nama }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" name="qty[]" class="form-control"
                               value="{{ $item->qty }}" min="1">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Batal</a>
    </form>

</div>
@endsection
