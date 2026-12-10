<div class="relative h-full w-full flex flex-col lg:flex-row items-center justify-between mt-8 mb-12">
    <iframe id="asset_dep" src="{{ route('assets.assets.preview',["asset" => $asset->id]) }}" scrolling="yes" frameborder="0"
        style="display: block;
    width: 100%;
    height: 800px;
    border:4px solid black;"></iframe>
</div>


