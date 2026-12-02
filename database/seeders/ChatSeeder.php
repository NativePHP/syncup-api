<?php

namespace Database\Seeders;

use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ChatSeeder extends Seeder
{
    public function run(): void
    {
        // Everyone gets the password 'password', so you can log in as any of them.
        // Maya is the account we demo as. David is the other side of the main chat.
        $me = $this->user('Maya Kapoor', 'maya@example.com');
        $amelia = $this->user('Amelia Chen', 'amelia@example.com');
        $david = $this->user('David Chen', 'david@example.com');
        $priya = $this->user('Priya Nair', 'priya@example.com');
        $emma = $this->user('Emma Wilson', 'emma@example.com');
        $alex = $this->user('Alex Rivera', 'alex@example.com');

        // Everyone else — plain users, so the list has enough chats to scroll.
        $cast = $this->cast();

        // The main conversation, with David. Spread over eight days so the date
        // separators show all three kinds: an actual date, Yesterday, and Today.
        $this->conversation($me, [$david], null, true, [
            [$david, 'Are we still doing something for your mum\'s birthday next weekend?', now()->subDays(8)->setTime(15, 40)],
            [$me,    "That's the plan.", now()->subDays(8)->setTime(15, 52)],
            [$me,    'I want to sort out the cake before anything else though.', now()->subDays(8)->setTime(15, 53)],
            [$david, 'Makes sense. How many people are we expecting?', now()->subDays(8)->setTime(16, 1)],
            [$david, "I'd keep it small, twenty or so, the people she actually wants to see rather than everyone she has ever met.", now()->subDays(8)->setTime(16, 2)],
            [$me,    "Agreed. I'll put a list together tonight.", now()->subDays(8)->setTime(16, 14)],
            [$david, 'Perfect.', now()->subDays(8)->setTime(16, 20)],

            [$david, 'Morning! I went past that bakery on the corner yesterday and had a proper look at what they do.', now()->subDays(4)->setTime(9, 12)],
            [$me,    'Oh nice, thank you. Did you ask about the lemon one?', now()->subDays(4)->setTime(9, 20)],
            [$david, 'I did.', now()->subDays(4)->setTime(9, 21)],
            [$david, 'They need three days notice for anything that size, and they can write on it if we tell them what we want by Tuesday. She said most people leave it too late and end up with whatever is in the window, which is exactly what happened to us last year.', now()->subDays(4)->setTime(9, 22)],
            [$david, 'Took a while to get a word in, it was busy.', now()->subDays(4)->setTime(9, 24)],
            [$me,    "That's exactly the kind of thing I would have forgotten.", now()->subDays(4)->setTime(9, 35)],

            [$me,    "Let's go through the rest of the list on Thursday.", now()->subDay()->setTime(14, 5)],
            [$david, 'Works for me.', now()->subDay()->setTime(14, 20)],
            [$me,    'One question, did we decide on the garden or the back room?', now()->subDay()->setTime(17, 2)],
            [$david, 'Garden. The back room was too warm last time and nobody stayed in it.', now()->subDay()->setTime(17, 30)],

            [$david, 'I booked the chairs already.', now()->subMinutes(55)],
            [$me,    'Great, that was the last thing I needed to do.', now()->subMinutes(40)],
            [$david, 'No problem. See you Thursday.', now()->subMinutes(8)],
        ]);

        // A group, left unread.
        $this->conversation($me, [$amelia, $alex], 'Design Team', false, [
            [$alex,   'Put the photos from the weekend in the shared folder.', now()->subHours(4)],
            [$amelia, 'Looking now.', now()->subHours(4)->addMinutes(10)],
            [$amelia, 'These are lovely. The ones from the garden especially.', now()->subHours(4)->addMinutes(15)],
            [$me,     'Agreed. Are we printing a few, or just sending them round?', now()->subHours(3)->subMinutes(30)],
            [$alex,   "Both. I'll order prints tomorrow.", now()->subHours(3)->subMinutes(20)],
            [$amelia, "Can you do one big one for her while you're at it?", now()->subHours(3)->subMinutes(10)],
            [$alex,   'Already done.', now()->subHours(3)->subMinutes(5)],
            [$alex,   'Looks good to me!', now()->subHours(3)],
        ]);

        // A short one from this morning, also unread.
        $this->conversation($me, [$priya], null, false, [
            [$priya, 'Hey! Any chance of a quick call this afternoon?', now()->subHours(2)->subMinutes(30)],
            [$me,    'Can do after three.', now()->subHours(2)->subMinutes(20)],
            [$priya, 'Three works.', now()->subHours(2)->subMinutes(15)],
            [$priya, 'I mostly want to agree who is bringing what before everyone starts buying the same thing.', now()->subHours(2)->subMinutes(12)],
            [$me,    'Good, that does need deciding.', now()->subHours(2)],
            [$priya, "I'll send a list over shortly.", now()->subMinutes(95)],
        ]);

        // Yesterday, already read.
        $this->conversation($me, [$amelia], null, true, [
            [$amelia, 'Do you have five minutes to look at something for me?', now()->subDay()->setTime(11, 2)],
            [$me,     'Sure, what is it?', now()->subDay()->setTime(11, 20)],
            [$amelia, 'The washing machine keeps stopping halfway, but only on the long cycle.', now()->subDay()->setTime(11, 24)],
            [$me,     "Sounds like the filter. I'll come round after lunch.", now()->subDay()->setTime(11, 31)],
            [$amelia, 'Thanks.', now()->subDay()->setTime(11, 33)],
        ]);

        // Days old, so the chat list shows a weekday instead of a time.
        $this->conversation($me, [$emma], null, true, [
            [$emma, 'Thanks for covering the standup yesterday.', now()->subDays(4)->setTime(9, 15)],
            [$me,   'No problem at all.', now()->subDays(4)->setTime(9, 40)],
            [$emma, 'Owe you one.', now()->subDays(4)->setTime(9, 41)],
        ]);

        $this->restOfTheList($me, $cast);
        $this->secondDevice($david, $cast);
    }

    /**
     * Plain users with names and emails, so there are enough chats to scroll.
     *
     * @return array<string, User>
     */
    private function cast(): array
    {
        $names = [
            'Aditi Sharma', 'Ben Carter', 'Daniel Okafor', 'Elena Petrova', 'Farhan Ali',
            'Grace Lin', 'Hassan Iqbal', 'Isabel Moreno', 'Jonas Weber', 'Keiko Tanaka',
            'Marcus Hale', 'Nadia Rahimi', 'Olivia Stone', 'Oscar Lindqvist', 'Quinn Harper',
            'Rahul Menon', 'Sofia Rossi', 'Tomas Silva', 'Uma Krishnan', 'Victor Diaz', 'Wen Zhao',
        ];

        $cast = [];

        foreach ($names as $name) {
            $slug = Str::slug(Str::before($name, ' '));
            $cast[$slug] = $this->user($name, $slug . '@example.com');
        }

        return $cast;
    }

    /**
     * Short chats that fill Maya's list, so it scrolls, and cover every time
     * format: a clock time for today, Yesterday, and a weekday or date beyond that.
     *
     * @param  array<string, User>  $cast
     */
    private function restOfTheList(User $me, array $cast): void
    {
        $threads = [
            ['grace', 45, false, [
                ['them', 'Did the deposit from last month ever come back?'],
                ['me', 'Checking now.'],
                ['them', 'No rush, just doing the books.'],
            ]],
            ['marcus', 80, true, [
                ['them', 'Flight lands at 6, so dinner at 8 works.'],
                ['me', "I'll book somewhere near the hotel."],
            ]],
            ['keiko', 150, false, [
                ['them', 'The dress came back from the tailor.'],
                ['them', 'They only took it in a little, which is better than I expected.'],
                ['me', 'That is a relief.'],
            ]],
            ['rahul', 200, true, [
                ['me', 'Are you around for a call tomorrow morning?'],
                ['them', 'Before 11 is best for me.'],
                ['me', 'Ten it is.'],
            ]],
            ['sofia', 320, true, [
                ['them', 'Sent over the photos from Saturday.'],
                ['me', 'These came out lovely, thank you.'],
            ]],
            ['daniel', 420, false, [
                ['them', 'Quick one, do you still have the photos from the picnic anywhere?'],
                ['me', 'Somewhere on the old phone. I will dig them out.'],
            ]],
            ['olivia', 26 * 60, true, [
                ['them', 'Thanks for the recommendation, we ended up going there.'],
                ['me', 'Glad it worked out!'],
                ['them', 'The place was packed by eight, so good call on booking early.'],
            ]],
            ['ben', 30 * 60, true, [
                ['me', 'Sending the recipe over tonight.'],
                ['them', 'Perfect, I will try it at the weekend.'],
            ]],
            ['aditi', 2 * 24 * 60, false, [
                ['them', 'Are you coming to the meetup on Thursday?'],
                ['them', 'A few people from the old place will be there.'],
            ]],
            ['hassan', 3 * 24 * 60, true, [
                ['them', 'Spare keys are with the neighbour on the left.'],
                ['me', 'Got it, thanks. Enjoy the holiday.'],
            ]],
            ['elena', 4 * 24 * 60, true, [
                ['me', 'Happy birthday!'],
                ['them', 'Thank you! We are doing something small on Saturday if you are free.'],
            ]],
            ['wen', 6 * 24 * 60, true, [
                ['them', 'Moved our catch-up to next week, hope that is alright.'],
                ['me', 'No problem at all.'],
            ]],
        ];

        foreach ($threads as [$slug, $minutesAgo, $read, $lines]) {
            $other = $cast[$slug];
            $count = count($lines);

            $this->conversation($me, [$other], null, $read, array_map(
                fn (array $line, int $i) => [
                    $line[0] === 'me' ? $me : $other,
                    $line[1],
                    // Walk backwards from the thread's age, so the last message
                    // is the one the list shows, spaced a few minutes apart.
                    now()->subMinutes($minutesAgo + ($count - 1 - $i) * 4),
                ],
                $lines,
                array_keys($lines),
            ));
        }

        // Two more groups, so the group preview isn't a one-off.
        $this->conversation($me, [$cast['sofia'], $cast['rahul'], $cast['uma']], 'Weekend Trip', false, [
            [$cast['sofia'], 'Booked the cottage, six nights, checking in Friday.', now()->subHours(7)],
            [$cast['rahul'], 'Amazing. Is there parking?', now()->subHours(6)->subMinutes(50)],
            [$cast['sofia'], 'Two spaces, so we should carpool.', now()->subHours(6)->subMinutes(30)],
            [$me, 'I can drive if someone navigates.', now()->subHours(6)],
            [$cast['uma'], 'Deal. I will make a playlist.', now()->subHours(5)->subMinutes(40)],
        ]);

        $this->conversation($me, [$cast['isabel'], $cast['jonas'], $cast['quinn'], $cast['victor']], 'Book Club', true, [
            [$cast['isabel'], 'Next one is the short story collection, in case anyone forgot.', now()->subDays(2)->setTime(19, 10)],
            [$cast['jonas'], 'Halfway through and enjoying it far more than the last one.', now()->subDays(2)->setTime(19, 25)],
            [$me, 'Low bar, to be fair.', now()->subDays(2)->setTime(19, 31)],
            [$cast['quinn'], 'Ha! Agreed.', now()->subDays(2)->setTime(19, 40)],
            [$cast['victor'], 'Same time Thursday?', now()->subDays(2)->setTime(20, 2)],
            [$cast['isabel'], 'Same time Thursday.', now()->subDays(2)->setTime(20, 5)],
        ]);
    }

    /**
     * David's own chats, so when you log in as him, his list isn't only Maya.
     *
     * @param  array<string, User>  $cast
     */
    private function secondDevice(User $them, array $cast): void
    {
        $this->conversation($them, [$cast['farhan']], null, false, [
            [$cast['farhan'], 'Did you get the invite for Monday?', now()->subMinutes(35)],
            [$them, 'Just accepted it.', now()->subMinutes(28)],
            [$cast['farhan'], 'Great, I will send the address over the weekend.', now()->subMinutes(24)],
        ]);

        $this->conversation($them, [$cast['nadia']], null, true, [
            [$them, 'Is the gym still doing the six month membership?', now()->subHours(5)],
            [$cast['nadia'], 'They changed it on Tuesday, it is twelve months now.', now()->subHours(4)->subMinutes(45)],
            [$them, 'Good to know, thanks.', now()->subHours(4)->subMinutes(30)],
        ]);

        $this->conversation($them, [$cast['ben'], $cast['oscar']], 'Friday Dinner', true, [
            [$cast['oscar'], 'Booking the table for eight on Friday unless anyone objects.', now()->subDay()->setTime(17, 5)],
            [$cast['ben'], 'No objections here.', now()->subDay()->setTime(17, 12)],
            [$them, 'Same. I will let the others know.', now()->subDay()->setTime(17, 20)],
        ]);

        $this->conversation($them, [$cast['tomas']], null, true, [
            [$cast['tomas'], 'Football on Sunday if we can get eight people.', now()->subDays(3)->setTime(20, 10)],
            [$them, 'Count me in.', now()->subDays(3)->setTime(20, 22)],
        ]);
    }

    private function user(string $name, string $email): User
    {
        return User::firstOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => Hash::make('password')],
        );
    }

    private function conversation(User $me, array $others, ?string $name, bool $read, array $thread): void
    {
        $chat = Chat::create(['name' => $name]);

        $chat->participants()->attach(
            array_merge([$me->id], array_column($others, 'id'))
        );

        foreach ($thread as [$sender, $body, $sentAt]) {
            Message::forceCreate([
                'chat_id' => $chat->id,
                'user_id' => $sender->id,
                'body' => $body,
                'created_at' => $sentAt,
                'updated_at' => $sentAt,
            ]);
        }

        if ($read) {
            $chat->participants()->updateExistingPivot($me->id, ['last_read_at' => now()]);
        }
    }
}
