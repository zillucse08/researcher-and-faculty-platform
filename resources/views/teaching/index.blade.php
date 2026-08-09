<x-layouts.public title="Teaching">
    <h1 class="text-3xl font-semibold tracking-tight text-neutral-900">Teaching</h1>

    @if ($currentCourses->isNotEmpty())
        <section class="mt-8">
            <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Current Courses</h2>
            <div class="mt-4 divide-y divide-neutral-200">
                @foreach ($currentCourses as $course)
                    <x-course-item :course="$course" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($previousCourses->isNotEmpty())
        <section class="mt-12">
            <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Previous Courses</h2>
            <div class="mt-4 divide-y divide-neutral-200">
                @foreach ($previousCourses as $course)
                    <x-course-item :course="$course" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($currentCourses->isEmpty() && $previousCourses->isEmpty())
        <p class="mt-8 text-neutral-500">No teaching information has been published yet.</p>
    @endif
</x-layouts.public>
