 @extends('layouts.app')

        @section('content')
        <div class="container" style="max-width: 800px; margin-top: 40px; margin-bottom: 50px;">
            
            <div class="card">
                
                <div class="card-body" style="padding: 40px;">
                    <h1 style="color: #111; margin-bottom: 15px;">عنوان تجريبي</h1>
            

                    <div class="card-text" style="font-size: 16px; line-height: 1.8; color: #444;">
                        <p>نصص تجريبي</p>
                    </div>
                    
                    <div class="card-footer" style="margin-top: 40px; justify-content: flex-start; gap: 15px;">
                        <a href="#" style="background-color: #eee; color: #333; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px;">العودة للقائمة</a>
                            <a href="#" style="background-color: #333; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px;">تعديل المقال</a>
                        </div>
                </div>
            </div>

        </div>
        @endsection