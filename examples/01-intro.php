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
