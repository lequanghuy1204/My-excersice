@extends('products.layout')
@section('content')
    <h2>Thêm sản phẩm</h2>
    <form action="{{ route('products.store') }}" method="POST" class="col-md-6">
        @csrf
        <input type="text" name="name" placeholder="Tên sản phẩm" class="form-control mb-2" required>
        <input type="number" name="price" placeholder="Giá" class="form-control mb-2" required>
        <input type="number" name="stock" placeholder="Số lượng" class="form-control mb-2" required>
        <button class="btn btn-success">Lưu lại</button>
    </form>
@endsection