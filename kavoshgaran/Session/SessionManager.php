<?php

namespace Kavoshgaran\Session;

class SessionManager
{
    const PIECE_KEY = 'piece_id';
    const HOLE_KEY = 'hole_id';
    const OWNER_KEY = 'owner_id';

    public static function getPieceId()
    {
        return session(self::PIECE_KEY);
    }

    public static function setPieceId(int $piece_id)
    {
        session([self::PIECE_KEY => $piece_id]);
    }

    public static function getHoleId()
    {
        return session(self::HOLE_KEY);
    }

    public static function setHoleId(int $hole_id)
    {
        session([self::HOLE_KEY => $hole_id]);
    }

    public static function getOwnerId()
    {
        return session(self::OWNER_KEY);
    }

    public static function setOwnerId(int $owner_id)
    {
        session([self::OWNER_KEY => $owner_id]);
    }
}
