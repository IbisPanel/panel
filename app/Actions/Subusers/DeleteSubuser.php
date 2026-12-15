<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Subusers;

use IbisPanel\Contracts\Subusers\DeletesSubusers;
use IbisPanel\Facades\Activity;
use IbisPanel\Jobs\RevokeSftpAccessJob;
use IbisPanel\Models\Server;
use IbisPanel\Models\Subuser;
use Illuminate\Foundation\Bus\PendingDispatch;
use Illuminate\Support\Facades\DB;

final readonly class DeleteSubuser implements DeletesSubusers
{
    public function delete(Server $server, Subuser $subuser): void
    {
        DB::transaction(function () use ($server, $subuser): void {
            $subuser->delete();

            $job = new RevokeSftpAccessJob($subuser->user->uuid, $server);
            DB::afterCommit(fn (): PendingDispatch => dispatch($job));
        });

        Activity::event('server:subuser.delete')
            ->subject($server, $subuser->user)
            ->property(['email' => $subuser->user->email, 'revoked' => true])
            ->log();
    }
}
