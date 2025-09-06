<?php 

namespace App\Constants;

class ConstantUtil {

	//mail expired
	const MAIL_EXPIRED = 1200;
	const TIME_SPAM_MAIL = 86400;
	//chỉ được 3 lần trong 1 ngày
	const AMOUNT_SPAM_MAIL = 2;

	//jwt
	public const JWT_SECRET = "5482389d348cfbe3634d4cbacd12c4fd7cc2e4e6fbf77a129c773c45da1bbf09";
	public const JWT_EXPIRE = 600000;

	public const JWT_EXPIRE_REFRESH = 180000;

	//rebate game
	const REBATE_GAME = 1000;

	//so lan sai password
	const MAX_PASSWORD_INVALID = 6;

	//time expired transaction local deposit
	const LOCAL_DEPOSIT_EXPIRED_AT = 15; //15 phut

	//time expired transaction coin deposit
	const COIN_DEPOSIT_EXPIRED_AT = 15; //15 phut

	//redis login key
	const REDIS_LOGIN_KEY = 'member_login_';

}