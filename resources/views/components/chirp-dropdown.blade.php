<div class="dropdown dropdown-start ml-auto">
    <div tabindex="0" role="button" class="btn btn-xs btn-ghost">
        <svg fill="#000000" viewBox="0 0 32 32" enable-background="new 0 0 32 32" id="Glyph" version="1.1"
            xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
            class="size-4 text-slate-800">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <path d="M13,16c0,1.654,1.346,3,3,3s3-1.346,3-3s-1.346-3-3-3S13,14.346,13,16z" id="XMLID_294_"></path>
                <path d="M13,26c0,1.654,1.346,3,3,3s3-1.346,3-3s-1.346-3-3-3S13,24.346,13,26z" id="XMLID_295_"></path>
                <path d="M13,6c0,1.654,1.346,3,3,3s3-1.346,3-3s-1.346-3-3-3S13,4.346,13,6z" id="XMLID_297_"></path>
            </g>
        </svg>
    </div>
    <ul tabindex="-1" class="dropdown-content menu bg-base-100 rounded-box z-1 w-28 p-2 shadow-sm text-xs font-semibold">
        <li>
            <a href="/chirps/{{ $chirp->id }}/edit">
                Edit
            </a>
        </li>
        <li>
            <form method="POST" action="/chirps/{{ $chirp->id }}">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('are u sure want to delete this chirp?')" class="text-error">
                    Delete
                </button>
            </form>
        </li>
    </ul>
</div>
