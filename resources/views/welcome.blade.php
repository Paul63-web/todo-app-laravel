@extends('layouts.default')
@section('content')
    <div class="d-flex mt-5 justify-content-center">
        <div class="card shadow-sm" style="width: 500px; height: 520px; overflow: auto;">
            <p class="h4 fw-semibold my-3 text-center">Add your tasks here</p>
            <form method="POST" action="{{route("task.add.post")}}" class="p-3">
                @csrf
                <div class="mb-3">
                    <input type="text" name="title" class="form-control">
                </div>
                <div class="mb-3">
                    <input type="datetime-local" name="deadline" class="form-control">
                </div>
                <div class="mb-3">
                    <textarea class="form-control" name="description" rows="3"></textarea>
                </div>
                <div class="text-center mb-2">
                    <button class="btn btn-success" type="submit">Submit</button>
                </div>
                @if (session()->has("success"))
                    <div class="alert alert-success">
                        {{session()->get("success")}}
                    </div>
                @endif

                @if (session("error"))
                    <div class="alert alert-danger">
                        {{session("error")}}
                    </div>
                @endif
                <div class="my-3 p-3 bg-body rounded shadow-sm"> 
                    <h6 class="border-bottom pb-2 mb-0">List of Tasks</h6>
                    @if ($tasks->count() ==0)
                    <p class="fw-normal h6 mt-2">You do not have any todo at the moment :(</p>                            
                    @endif
                                @foreach ($tasks as $task)
                    <div class="d-flex text-body-secondary pt-3"> 
                    {{-- Status icon --}}
                    @if (is_null($task->status))
                        {{-- Pending loader --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                            class="icon icon-tabler icons-tabler-outline icon-tabler-loader">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 6l0 -3" />
                            <path d="M16.25 7.75l2.15 -2.15" />
                            <path d="M18 12l3 0" />
                            <path d="M16.25 16.25l2.15 2.15" />
                            <path d="M12 18l0 3" />
                            <path d="M7.75 16.25l-2.15 2.15" />
                            <path d="M6 12l-3 0" />
                            <path d="M7.75 7.75l-2.15 -2.15" />
                        </svg>
                    @elseif ($task->status == "completed")
                        {{-- Completed check --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                            viewBox="0 0 24 24" fill="currentColor" 
                            class="icon icon-tabler icons-tabler-filled icon-tabler-square-rounded-check text-success">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 2c-.218 0 -.432 .002 -.642 .005l-.616 .017l-.299 .013l-.579 .034l-.553 .046c-4.785 .464 -6.732 2.411 -7.196 7.196l-.046 .553l-.034 .579c-.005 .098 -.01 .198 -.013 .299l-.017 .616l-.004 .318l-.001 .324c0 .218 .002 .432 .005 .642l.017 .616l.013 .299l.034 .579l.046 .553c.464 4.785 2.411 6.732 7.196 7.196l.553 .046l.579 .034c.098 .005 .198 .01 .299 .013l.616 .017l.642 .005l.642 -.005l.616 -.017l.299 -.013l.579 -.034l.553 -.046c4.785 -.464 6.732 -2.411 7.196 -7.196l.046 -.553l.034 -.579c.005 -.098 .01 -.198 .013 -.299l.017 -.616l.005 -.642l-.005 -.642l-.017 -.616l-.013 -.299l-.034 -.579l-.046 -.553c-.464 -4.785 -2.411 -6.732 -7.196 -7.196l-.553 -.046l-.579 -.034a28.058 28.058 0 0 0 -.299 -.013l-.616 -.017l-.318 -.004l-.324 -.001zm2.293 7.293a1 1 0 0 1 1.497 1.32l-.083 .094l-4 4a1 1 0 0 1 -1.32 .083l-.094 -.083l-2 -2a1 1 0 0 1 1.32 -1.497l.094 .083l1.293 1.292l3.293 -3.292z" fill="currentColor" stroke-width="0" />
                        </svg>
                    @endif

                    {{-- Task details --}}
                    <div class="pb-3 mb-0 small lh-sm border-bottom w-100"> 
                        <div class="d-flex justify-content-between"> 
                            <strong class="text-gray-dark fw-normal 
                                        @if($task->status == 'completed') text-muted text-decoration-line-through @endif">
                                <span class="fw-bold">{{ $task->title }}</span> | {{ $task->deadline }}
                            </strong>

                            <div>
                                {{-- Toggle status --}}
                                <a href="{{ route('task.status.update', $task->id) }}" class="btn btn-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                                        viewBox="0 0 24 24" fill="currentColor" 
                                        class="icon icon-tabler icons-tabler-filled icon-tabler-circle-check text-success">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M17 3.34a10 10 0 1 1 -14.995 8.984l-.005 -.324l.005 -.324a10 10 0 0 1 14.995 -8.336zm-1.293 5.953a1 1 0 0 0 -1.32 -.083l-.094 .083l-3.293 3.292l-1.293 -1.292l-.094 -.083a1 1 0 0 0 -1.403 1.403l.083 .094l2 2l.094 .083a1 1 0 0 0 1.226 0l.094 -.083l4 -4l.083 -.094a1 1 0 0 0 -.083 -1.32z" />
                                    </svg>
                                </a>

                                {{-- Delete task --}}
                                <a href="{{ route('task.delete', $task->id) }}" class="btn btn-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                                        viewBox="0 0 24 24" fill="currentColor" 
                                        class="icon icon-tabler icons-tabler-filled icon-tabler-trash-x text-danger">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M20 6a1 1 0 0 1 .117 1.993l-.117 .007h-.081l-.919 11a3 3 0 0 1 -2.824 2.995l-.176 .005h-8c-1.598 0 -2.904 -1.249 -2.992 -2.75l-.005 -.167l-.923 -11.083h-.08a1 1 0 0 1 -.117 -1.993l.117 -.007h16zm-9.489 5.14a1 1 0 0 0 -1.218 1.567l1.292 1.293l-1.292 1.293l-.083 .094a1 1 0 0 0 1.497 1.32l1.293 -1.292l1.293 1.292l.094 .083a1 1 0 0 0 1.32 -1.497l-1.292 -1.293l1.292 -1.293l.083 -.094a1 1 0 0 0 -1.497 -1.32l-1.293 1.292l-1.293 -1.292l-.094 -.083z" />
                                        <path d="M14 2a2 2 0 0 1 2 2a1 1 0 0 1 -1.993 .117l-.007 -.117h-4l-.007 .117a1 1 0 0 1 -1.993 -.117a2 2 0 0 1 1.85 -1.995l.15 -.005h4z" />
                                    </svg>
                                </a>
                            </div>
                        </div>  

                        {{-- Description --}}
                        <span class="d-block @if($task->status == 'completed') text-muted text-decoration-line-through @endif">
                            {{ $task->description }}
                        </span>
                    </div> 
                </div>                        
            @endforeach

                </div>
                <a class="w-100 btn btn-danger" href="{{route("logout")}}"> 
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-power">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M7 6a7.75 7.75 0 1 0 10 0" />
                        <path d="M12 4l0 8" />
                    </svg>
                    Logout
                </a>
            </form>
        </div>
    </div>
@endsection