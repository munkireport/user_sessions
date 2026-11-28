<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(User_sessions_model::class, function (Faker\Generator $faker) {
    $users = [
        ['user' => 'demo', 'uid' => '501'],
        ['user' => 'admin', 'uid' => '502'],
        ['user' => 'guest', 'uid' => '201'],
    ];
    $u = $faker->randomElement($users);
    $event = $faker->randomElement(['login', 'logout', 'sshlogin', 'reboot', 'shutdown']);
    $remote = ($event === 'sshlogin');

    return [
        'event' => $event,
        'time' => $faker->dateTimeBetween('-14 days')->format('Y-m-d H:i:s'),
        'user' => $u['user'],
        'uid' => $u['uid'],
        'remote_ssh' => $remote ? '10.0.' . $faker->numberBetween(0, 255) . '.' . $faker->numberBetween(2, 254) : '',
    ];
});
