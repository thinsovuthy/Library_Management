<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $real = [
            ['978-0-13-468599-1', 'Clean Code', 'Robert C. Martin', 'Computer Science', 2008, 3],
            ['978-1-4919-1889-0', 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'Computer Science', 2021, 2],
            ['978-0-262-03384-8', 'Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', 2009, 0],
            ['978-0-07-338309-4', 'Engineering Mechanics', 'Russell C. Hibbeler', 'Engineering', 2016, 4],
            ['978-1-118-96059-2', 'Calculus: Early Transcendentals', 'James Stewart', 'Mathematics', 2015, 5],
            ['978-9-99-635712-4', 'Tum Teav', 'Preah Botumthera Som', 'Khmer Literature', 2005, 6],
            ['978-0-19-431251-3', 'Oxford Practice Grammar', 'John Eastwood', 'English', 2019, 0],
        ];

        foreach ($real as $i => [$isbn, $title, $author, $cat, $year, $copies]) {
            Book::create([
                'isbn' => $isbn,
                'title' => $title,
                'author' => $author,
                'category' => $cat,
                'year' => $year,
                'copies' => $copies,
                'shelf' => 'A-0' . ($i + 1),
            ]);
        }

        for ($i = 8; $i <= 30; $i++) {
            Book::create([
                'isbn' => '978-0-00-' . str_pad($i, 6, '0', STR_PAD_LEFT) . '-0',
                'title' => "Sample Book $i",
                'author' => "Author $i",
                'category' => Book::CATEGORIES[$i % 5],
                'year' => 2000 + ($i % 26),
                'copies' => $i % 4,
                'shelf' => 'B-' . $i,
            ]);
        }

        $members = [
            ['Sok Dara', 'dara.sok@student.rupp.edu.kh', '012 345 678', '2026-09-15'],
            ['Chan Sophea', 'sophea.chan@student.rupp.edu.kh', '097 221 908', '2026-09-15'],
            ['Kim Lida', null, '088 765 432', '2026-10-02'],
            ['Heng Rithy', 'rithy.heng@student.rupp.edu.kh', null, '2026-10-10'],
            ['Ly Bopha', 'bopha.ly@student.rupp.edu.kh', '016 554 320', '2026-10-21'],
        ];

        foreach ($members as $i => [$name, $email, $phone, $joined]) {
            Member::create([
                'code' => sprintf('MEM-%04d', $i + 1),
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'joined_at' => $joined,
            ]);
        }

        for ($i = 6; $i <= 20; $i++) {
            Member::create([
                'code' => sprintf('MEM-%04d', $i),
                'name' => "Member $i",
                'email' => "member$i@student.rupp.edu.kh",
                'phone' => '010 000 ' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'joined_at' => '2026-11-' . str_pad($i, 2, '0', STR_PAD_LEFT),
            ]);
        }
    }
}