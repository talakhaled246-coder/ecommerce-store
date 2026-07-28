@extends('layouts.app')

@section('content')

<div class="container" style="max-width: 600px; margin-top: 40px; margin-bottom: 40px;">

    <div class="card">

        <div class="card-body">

            <h2 style="margin-bottom:20px; border-bottom:1px solid #eee; padding-bottom:10px;">
                تعديل البوست
            </h2>

            <form action="{{ route('posts.update', $post->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div style="margin-bottom:20px;">

                    <label for="title" style="display:block; font-weight:bold; margin-bottom:8px;">
                        عنوان البوست
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $post->title) }}"
                        style="width:100%; padding:12px; border:1px solid #ddd; border-radius:4px; font-family:inherit;">
                        @error('title')
    <p style="color:red; margin-top:5px;">
        {{ $message }}
    </p>
@enderror

                </div>

                <div style="margin-bottom:20px;">

                    <label for="content" style="display:block; font-weight:bold; margin-bottom:8px;">
                        المحتوى
                    </label>

                    <textarea
                        name="content"
                        id="content"
                        rows="6"
                        style="width:100%; padding:12px; border:1px solid #ddd; border-radius:4px; font-family:inherit; resize:vertical;">{{ old('content', $post->content) }}</textarea>

                        @error('content')
    <p style="color:red; margin-top:5px;">
        {{ $message }}
    </p>
@enderror
                </div>

                <div style="display:flex; gap:10px;">

                    <button
                        type="submit"
                        style="background-color:#ff2d20; color:white; padding:10px 20px; border:none; border-radius:4px; cursor:pointer; font-weight:bold;">
                        حفظ التعديلات
                    </button>

                    <a
                        href="{{ route('posts.index') }}"
                        style="background-color:#eee; color:#333; padding:10px 20px; text-decoration:none; border-radius:4px;">
                        إلغاء
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection