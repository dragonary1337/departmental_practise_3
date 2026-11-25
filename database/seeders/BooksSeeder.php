<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class BooksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(['email' => 'test@example.com'], [
            'name' => 'Test User',
            'password' => 'password',
            'email_verified_at' => now(),
        ]);

        $sampleBooks = [
            [
                'title' => 'The Library at the End of the Road',
                'author' => 'Amelia Rivers',
                'category' => 'fiction',
                'unit_price' => 14.99,
                'description' => 'A librarian uncovers the stories and secrets of a remote village.',
                'availability_status' => 'available',
            ],
            [
                'title' => 'A Map of Quiet Places',
                'author' => 'Thomas Wren',
                'category' => 'fiction',
                'unit_price' => 12.50,
                'description' => 'A reflective novel about finding home after a difficult journey.',
                'availability_status' => 'unavailable',
            ],
            [
                'title' => 'Everyday Budgeting for Beginners',
                'author' => 'Nina Patel',
                'category' => 'nonfiction',
                'unit_price' => 18.00,
                'description' => 'Practical steps for planning expenses, saving money, and setting goals.',
                'availability_status' => 'available',
            ],
            [
                'title' => 'A Practical Guide to Urban Gardening',
                'author' => 'Marco Silva',
                'category' => 'nonfiction',
                'unit_price' => 21.75,
                'description' => 'Guidance for growing herbs and vegetables in small city spaces.',
                'availability_status' => 'unavailable',
            ],
            [
                'title' => 'Introduction to Web Development',
                'author' => 'Grace Chen',
                'category' => 'academic',
                'unit_price' => 32.00,
                'description' => 'An introductory textbook covering HTML, CSS, JavaScript, and web concepts.',
                'availability_status' => 'available',
            ],
            [
                'title' => 'Fundamentals of Database Design',
                'author' => 'David Okafor',
                'category' => 'academic',
                'unit_price' => 36.50,
                'description' => 'A foundational text on relational data modeling and database design.',
                'availability_status' => 'unavailable',
            ],
            [
                'title' => 'Mia and the Missing Kite',
                'author' => 'Sophie Brooks',
                'category' => 'childrenBook',
                'unit_price' => 9.99,
                'description' => 'Mia and her friends work together to find a kite before sunset.',
                'availability_status' => 'available',
            ],
            [
                'title' => 'Counting Stars with Lolo',
                'author' => 'Benji Flores',
                'category' => 'childrenBook',
                'unit_price' => 8.50,
                'description' => 'A gentle bedtime story that introduces counting through the night sky.',
                'availability_status' => 'unavailable',
            ],
        ];

        foreach ($sampleBooks as $sampleBook) {
            $user->books()->updateOrCreate(
                ['title' => $sampleBook['title']],
                $sampleBook,
            );
        }
    }
}
