
@include('layouts.header')

<div class="px-3">
    <div class="container-fluid">
        <div class="py-3 py-lg-4">
            <div class="row">
                <div class="col-lg-6">
                    <h4 class="mb-3 text-capitalize">Edit {{ str_replace('_', ' ', $doc) }}</h4>
                </div>
                <div class="col-lg-6">
                    <div class="d-none d-lg-block">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <form action="{{ route('client.corporatetaxreturnfiling.update', $doc) }}" method="POST" enctype="multipart/form-data" style="background:white;border-radius:16px;padding:15px">
                    @csrf
                    @method('PUT')
    
                    @php
                        $raw = $registration->$doc ?? '';
                    
                        $text = '';
                        $files = [];
                    
                        if (is_string($raw) && str_starts_with($raw, '[')) {
                            // Old format: just file array
                            $files = json_decode($raw, true) ?? [];
                        } elseif (is_string($raw) && str_starts_with($raw, '{')) {
                            // New format: structured text + files
                            $value = json_decode($raw, true);
                            $text = $value['text'] ?? '';
                            $files = $value['files'] ?? [];
                        } elseif (is_string($raw)) {
                            // Old format: just plain text
                            $text = $raw;
                        }
                    @endphp
                    
                    {{-- Existing Files --}}
                    @if (!empty($files))
                        <div class="mb-4">
                            <strong>Current Files:</strong>
                            <ul>
                                @foreach ($files as $file)
                                    <?php /* <li><a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">View File</a></li> */ ?>
                                    
                                    <li>
                                        <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">
                                            {{ basename($file) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    {{-- Text field --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">{{ ucwords(str_replace('_', ' ', $doc)) }} (Text)</label>
                        <input type="text" name="text_field_value" class="form-control" value="{{ $text }}">
                    </div>
    
    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" name="replace_file" id="replace-file">
                        <label class="form-check-label" for="replace-file">Replace existing files</label>
                    </div>
    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Upload New Files(PDF/Image/Excel/CSV/Word) — You can select multiple files</label>
                        <input type="file" name="{{ $doc }}_files[]" class="form-control" multiple
                        accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                        <small class="text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple files.</small>
                    </div>
                    
                    @if ($errors->any())
                        <div class="alert alert-danger mt-2">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <button type="submit" class="submit-btn">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div><!-- container -->
</div><!-- content -->


<style>
    .submit-btn{
        width: 12% !important;
    }
    li a{
        color: #000;
    }
</style>
@include('layouts.footer')