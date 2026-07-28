

@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 600px; margin-top: 40px; margin-bottom: 40px;">

    <div class="card">
        <div class="card-body">
            <h2 style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">إضافة بوست جديد</h2>

            <form action="{{ route('posts.store') }}" method="POST">
                  @csrf

                <div style="margin-bottom: 20px;">
                    <label for="title" style="display: block; font-weight: bold; margin-bottom: 8px;">عنوان البوست</label>

                    <input
                        type="text"
                        name="title"
                        id="title"
   value="{{ old('title') }}"
    style="width:100%; padding:12px; border:1px solid #ddd; border-radius:4px; font-family:inherit;">

@error('title')
    <p style="color:red; margin-top:5px;">
        {{ $message }}
    </p>
@enderror                </div>

                <div style="margin-bottom: 20px;">
                    <label for="content" style="display: block; font-weight: bold; margin-bottom: 8px;">المحتوى</label>

                    <textarea
                        name="content"
                        id="content"
                        rows="6"
    style="width:100%; padding:12px; border:1px solid #ddd; border-radius:4px; font-family:inherit; resize:vertical;">{{ old('content') }}</textarea>

@error('content')
    <p style="color:red; margin-top:5px;">
        {{ $message }}
    </p>
@enderror                </div>

                <button type="submit">
                    حفظ البوست
                </button>

            </form>

        </div>
    </div>

</div>
@endsection