@if(session('status'))<div class="feedback success" role="status"><x-workspace-icon name="check" />{{ session('status') }}</div>@endif
@if($errors->any())<div class="feedback error" role="alert"><strong>راجع البيانات التالية:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
