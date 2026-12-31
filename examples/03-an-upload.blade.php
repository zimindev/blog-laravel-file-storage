<form method="post" action="{{ route('photos.store') }}" enctype="multipart/form-data">
  @csrf
  <label for="photo">Photo</label>
  <input id="photo" type="file" name="photo" accept="image/*">
  @error('photo') <p>{{ $message }}</p> @enderror
  <button>Upload</button>
</form>
