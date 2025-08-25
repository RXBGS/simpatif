@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto p-6 bg-white rounded shadow">
  <h2 class="text-xl font-semibold mb-4">Upload Dokumen Jadwal</h2>
  <form action="{{ route('admin.jadwal.upload.process') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="jadwal_file" class="mb-4 w-full" required />
    <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
      Upload
    </button>
  </form>
</div>
@endsection
