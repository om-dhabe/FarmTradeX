@extends('trader.layouts.app')

@section('title', 'Inventory - ' . ($product->product_name ?? 'Product'))

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Inventory for: {{ $product->product_name }}</h3>
        <a href="{{ route('trader.products.inventory.create', $product->id) }}" class="btn btn-primary">Add
            Inventory</a>
    </div>

    @if($inventories->count())
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Consignment</th>
                <th>Quantity</th>
                <th>Available</th>
                <th>Reserved</th>
                <th>Sold</th>
                <th>Final Price</th>
                <th>Validity</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventories as $inv)
            <tr>
                <td>{{ $loop->iteration + ($inventories->currentPage() -1) * $inventories->perPage() }}</td>
                <td>
                    {{ $inv->consignmentNames }}
                    @if($inv->quantityLabel && $inv->quantityLabel !== 'N/A')
                        - 
                        @if($inv->custom_quantity)
                        <span class="badge bg-info">{{ $inv->quantityLabel }}</span>
                        @else
                        {{ $inv->quantityLabel }}
                        @endif
                    @endif
                </td>
                <td>{{ $inv->net_weight ?? '-' }}</td>
                <td>{{ $inv->available_quantity }}</td>
                <td>{{ $inv->reserved_quantity }}</td>
                <td>{{ $inv->sold_quantity }}</td>
                <td>₹{{ number_format($inv->final_price,2) }}</td>
                <td>
                    @if($inv->valid_until)
                        {{ $inv->valid_until->format('d M, Y') }}<br>
                        <small class="text-muted">({{ $inv->valid_until->diffForHumans() }})</small>
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($inv->status === 'active')
                        <span class="badge bg-success">Active</span>
                    @elseif($inv->status === 'inactive')
                        <span class="badge bg-danger">Inactive</span>
                    @else
                        <span class="badge bg-secondary">{{ $inv->status }}</span>
                    @endif
                </td>
                <td>
                    @if($inv->status === 'inactive')
                    <form action="{{ route('trader.products.inventory.resubmit', [$product->id, $inv->id]) }}"
                        method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success" title="Resubmit without changes">Resubmit</button>
                    </form>
                    @endif
                    <a href="{{ route('trader.products.inventory.edit', [$product->id, $inv->id]) }}"
                        class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('trader.products.inventory.destroy', [$product->id, $inv->id]) }}"
                        method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete inventory?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $inventories->links() }}
    @else
    <p>No inventory items found.</p>
    @endif
</div>
@endsection