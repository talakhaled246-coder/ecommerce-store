@extends('layouts.app')

@section('content')

<div class="container">

    <div class="header-text" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>المقالات</h2>

        <a href="{{ route('posts.create') }}"
           style="background-color:#ff2d20; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; font-weight:bold;">
            إنشاء مقال جديد
        </a>
    </div>

    <div class="posts-grid">

        @foreach($posts as $post)

        <div class="card">

            <div class="card-img" style="display:flex; align-items:center; justify-content:center; color:#999;">
                صورة المقال
            </div>

            <div class="card-body">

                <h3 class="card-title">
                    {{ $post->title }}
                </h3>

                <p class="card-text">
                    {{ $post->content }}
                </p>

                <div class="card-footer">

                    <span class="badge">جديد</span>

                    <div>

                        <a href="{{ route('posts.edit', $post->id) }}"
                           style="color:#333; text-decoration:none; margin-left:15px; font-size:14px;">
                            تعديل
                        </a>

                        <form action="#" method="POST" style="display:inline;">
                            <button type="submit"
                                    style="background:none; border:none; color:#ff2d20; cursor:pointer; font-size:14px;">
                                حذف
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection