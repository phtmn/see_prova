<?php

namespace App\Services;

use App\Models\Award;
use App\Models\User;
use App\Models\UserAwards;

class TrokinService
{
    private $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function deposit(string $award)
    {
        $userAward = UserAwards::where('award', $award)
            ->where('user_id', $this->user->id)
            ->first();

        if ($userAward) {
            if ($this->checkIfAwardCanRepeat($award)) {
                $this->send($award);
            };
        } else {
            $this->send($award);
        }
    }

    public function transfer(float $amount, User $receiver)
    {
        $balance = $this->user->balance()->firstOrCreate([]);

        return  $balance->transfer($this->user, $amount, $receiver, 'Transferência');
    }

    private function checkIfAwardCanRepeat(string $award)
    {
        $award = Award::where('award', $award)->first();
        return (bool)$award->can_reply;
    }

    private function send($award)
    {
        $award = Award::where("award", '=', $award)->first();

        $balance = $this->user->balance()->firstOrCreate([]);
        $balance->deposit($this->user, $award->value, $award->description);

        UserAwards::create([
            'user_id' => $this->user->id,
            'award' => $award->award,
            'date' => now(),
        ])->first();
    }
}
