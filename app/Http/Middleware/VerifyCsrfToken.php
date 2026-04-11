<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'editAstrolgerCategoryApi',
        'astrologyCategoryStatusApi',
        'verifiedAstrologerApi',
        'addAstrolgerCategoryApi',
        'editBlogApi',
        'addBlogApi',
        'deleteUser',
        'editProductApi',
        'addProductDetailApi',
        'releaseAmount',
        'admin/ask-master',
        'admin/ask-chatgpt',
        'api/addpayment',
        'api/getRechargeAmount',
        'api/getAstrologerStory',
        'api/getRecommendedPujaApi',
        'api/getRecommendedProductsApi',
        'api/validateSession',
        'api/random-chat',
        'api/getWalletAmount',
        'api/getWalletTransaction',
        'api/getPaymentMethod',
        'api/kundali/*',
        'api/chatRequest/*',
        'api/callRequest/*',
        'api/KundaliMatching/*',
        'api/getKundaliReportById',
        'api/getcurrentDuration',
        'api/getcurrentCallDuration',
        'api/checkChatSessionAvailable',
        'api/checkCallSessionAvailable',
        'api/firebase/custom-token',
        'api/updatechatMinute',
        'api/addStatus',
        'api/savetoken',
        'api/chatcallrequest/deleteauto',
        'api/deleteChatCallRequest',
        'api/waitlist/*',
        'api/pdf/price',
        'api/getCustomerHome',
        'api/getSkill',
        'api/getLanguage',
        'api/getproductCategory',
        'api/clickStory'
    ];
}
