@extends('products.layout')
@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Danh sách sản phẩm</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Thêm mới</a>
    </div>
    <table class="table table-bordered">
        <tr><th>Tên</th><th>Giá</th><th>Kho</th><th>Hành động</th></tr>
        @foreach($products as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ number_format($p->price) }}</td>
            <td>{{ $p->stock }}</td>
            <td>
                <form action="{{ route('products.destroy', $p->id) }}" method="POST">
                    <a href="{{ route('products.edit', $p->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection