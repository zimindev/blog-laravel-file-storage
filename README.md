# Laravel File Storage: Uploads, Public Files and S3 📁

![Laravel File Storage: Uploads, Public Files and S3](cover.png)

> Save and serve files with Laravel Storage: disks, uploads with validation, public links, private downloads, S3 and fake disks.

📖 Read on the blog: [blog.zimin.dev/laravel-file-storage-upload-images-s3](https://blog.zimin.dev/laravel-file-storage-upload-images-s3/)

▶️ Live demo: [zimindev.github.io/blog-laravel-file-storage](https://zimindev.github.io/blog-laravel-file-storage/)

Hi, friends! Today the files lie next to the site, and tomorrow in the cloud. With `Storage` the code does not change, only a line in the settings does. In the demo we write to a disk in the memory of the browser.

```php
<?php
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{Route, Storage};

Storage::put('notes/first.txt', 'Hello, Storage!');
Storage::append('notes/first.txt', 'The second line');
Storage::copy('notes/first.txt', 'notes/copy.txt');

foreach (Storage::files('notes') as $path) {
    echo $path, ': ', Storage::size($path), " bytes\n";
}
echo Storage::get('notes/first.txt'), "\n";
var_dump(Storage::exists('notes/third.txt'));

// what happens with an uploaded file
$file = UploadedFile::fake()->createWithContent('../../my cat.txt', 'meow');
$path = $file->store('uploads');

echo "\nThe name from the visitor: ", $file->getClientOriginalName(), "\n";
echo 'Our name: ', preg_replace('/\w{34}(?=\.)/', '…', $path), "\n";
```

`store()` gives a random name, so files do not overwrite each other and nobody gets out of the folder.

## Three disks

- `local`: `storage/app/private`. Not visible from the web: invoices, documents.
- `public`: `storage/app/public`. Avatars and photos for everyone.
- `s3`: a cloud. Not only Amazon: Cloudflare R2, MinIO and others speak the same language.

```bash
php artisan storage:link    # public/storage → storage/app/public
```

Without this command pictures from the `public` disk will give 404.

## An upload

```blade
<form method="post" action="{{ route('photos.store') }}" enctype="multipart/form-data">
  @csrf
  <label for="photo">Photo</label>
  <input id="photo" type="file" name="photo" accept="image/*">
  @error('photo') <p>{{ $message }}</p> @enderror
  <button>Upload</button>
</form>
```

```php
public function store(Request $request): RedirectResponse
{
    $request->validate([
        'photo' => ['required', 'image', 'mimes:jpg,png,webp', 'max:5120', 'dimensions:max_width=6000'],
    ]);

    $path = $request->file('photo')->store('photos', 'public');
    $request->user()->photos()->create(['path' => $path]);

    return back()->with('status', 'Saved');
}
```

```blade
<img src="{{ Storage::url($photo->path) }}" alt="{{ $photo->title }}">
```

Keep only the path in the database and not the whole address: then moving to another domain or to a cloud will be painless.

## Never do this

```php
$file->storeAs('photos', $file->getClientOriginalName(), 'public');
```

The name comes from the visitor. Two files called `photo.jpg` will overwrite each other, and strange characters will break the address. Save the original name in a separate column if you want to show it.

## Private files

```php
Route::get('/invoices/{invoice}', function (Invoice $invoice) {
    Gate::authorize('view', $invoice);

    return Storage::download($invoice->path, "invoice-$invoice->id.pdf");
})->middleware('auth');
```

A temporary link that will stop working by itself:

```php
$url = Storage::temporaryUrl($invoice->path, now()->addMinutes(10));
```

## Delete together with the record

`app/Models/Photo.php`:

```php
protected static function booted(): void
{
    static::deleted(fn (Photo $photo) => Storage::disk('public')->delete($photo->path));
}
```

## Move to S3

```bash
composer require league/flysystem-aws-s3-v3
```

`.env`:

```text
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=key
AWS_SECRET_ACCESS_KEY=secret
AWS_DEFAULT_REGION=auto
AWS_BUCKET=shop
AWS_ENDPOINT=https://account.r2.cloudflarestorage.com
```

If you did not write the disk by name in the code, nothing else needs to be changed.

## If a large file does not upload

The limits are in three places: `max:` in the validation, `upload_max_filesize` and `post_max_size` in PHP, and `client_max_body_size` in Nginx.

Read more: [File storage in the Laravel documentation](https://laravel.com/docs/13.x/filesystem).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real Laravel application in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-laravel-playground](https://github.com/zimindev/blog-laravel-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-three-disks.sh](examples/02-three-disks.sh)
- [03-an-upload.blade.php](examples/03-an-upload.blade.php)
- [04-an-upload.php](examples/04-an-upload.php)
- [05-an-upload.blade.php](examples/05-an-upload.blade.php)
- [06-never-do-this.php](examples/06-never-do-this.php)
- [07-private-files.php](examples/07-private-files.php)
- [08-private-files.php](examples/08-private-files.php)
- [09-delete-together-with-the-record.php](examples/09-delete-together-with-the-record.php)
- [10-move-to-s3.sh](examples/10-move-to-s3.sh)
- [11-move-to-s3.txt](examples/11-move-to-s3.txt)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
