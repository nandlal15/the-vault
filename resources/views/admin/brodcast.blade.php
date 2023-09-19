@extends('admin.layouts.app')
@section('content')

 
<div class="" tabindex="-1" role="dialog" aria-labelledby="editAppPageModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            
            <div class="modal-body">
                <form method="post" action="{{route('submitBrodcast')}}"  enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="page_content">Brodcast Message</label>
                        <textarea class="form-control" name="brodcast_message" required id="page_content"></textarea>
                    </div>
                    <div class="form-group">
                        
                        <button type="submit" class="btn btn-primary m-auto d-block rounded-0" style="width:200px">Submit</button>
                    </div>
                    <table class="table table-striped table-bordered nowrap dataTable no-footer" role="grid" aria-describedby="appPage-list_info" style="width: 100%">
                        <thead>
                            <tr role="row">
                                <th class="sorting_asc" tabindex="0" aria-controls="appPage-list" rowspan="1" colspan="1" aria-sort="ascending" aria-label="#: activate to sort column descending" style="width: 46px;">#</th>
                                <th class="sorting" tabindex="0" aria-controls="appPage-list" rowspan="1" colspan="1" aria-label="Title: activate to sort column ascending" style="width: 287px;">Email</th>
                                <th width="150px" class="sorting_disabled" rowspan="1" colspan="1" aria-label="Action" style="width: 116px;">Select All<input type="checkbox" id="ckbCheckAll" /></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                 $i=1 ;
                             @endphp
                              @foreach($users as $user)
                        <tr role="row" class="odd">
                            <td class="sorting_1">{{ $i++ }}</td>
                            <td>{{$user->email}}</td>
                            <td> <input type="checkbox" id="{{$user->id}}" name="{{$user->email}}" value="{{$user->email}}" class="checkBoxClass">
                            </td>
                        </tr>
                            @endforeach
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js" integrity="sha512-pumBsjNRGGqkPzKHndZMaAG+bir374sORyzM3uulLV14lN5LyykqNk8eEeUlUkB3U0M4FApyaHraT65ihJhDpQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
        $(document).ready(function () {
            $("#ckbCheckAll").click(function () {
            $(".checkBoxClass").attr('checked', this.checked);
        });
    });
</script>