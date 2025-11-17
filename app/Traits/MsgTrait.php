<?php

namespace App\Traits;

//use App\Models\AdminRole;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;


trait MsgTrait
{

    function ErrorPermission()
    {
        if (app()->getLocale() === 'en') {
            $message = "Sorry, you do not have these permissions";
        } else {
            $message = "عفوا انت لا تمتلك هذه الصلاحية";
        }
        return $message;
    }

    function AcNotActMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "Your account is not active!";
        } else {
            $message = "حسابك غير نشط";
        }
        return $message;
    }

    function PlConfirmMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "Please confirm your email to activate you vendor account!";
        } else {
            $message = "يرجى تأكيد بريدك الإلكتروني لتفعيل حساب البائع";
        }
        return $message;
    }

    function upPassMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "Admin password has been updated successfully!";
        } else {
            $message = "تم تحديث كلمة المرور بنجاح";
        }
        return $message;
    }

    function SuccessSaveMsg()
    {
        if (app()->getLocale() === 'ar') {
            $message = "Added successfully!";
        } else {
            $message = "تم الاضافة بنجاح";
        }
        return $message;
    }

    /**
     * @return string
     */
    function activeMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "Status";
        } else {
            $message = "الحالة";
        }
        return $message;
    }

    function SuccessUpdateMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "Updated Successfully";
        } else {
            $message = "تم التحديث بنجاح";
        }
        return $message;
    }

    function SuccessRestoreMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "Restore Successfully";
        } else {
            $message = "تم الاستعادة بنجاح";
        }
        return $message;
    }

    function SuccessDeleteMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "Delete successfully";
        } else {
            $message = "تم الحذف بنجاح";
        }
        return $message;
    }

    function SuccessDeleteImgMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "Delete image successfully";
        } else {
            $message = "تم حذف الصورة بنجاح";
        }
        return $message;
    }

    function SuccessDeleteVidMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "Delete video successfully";
        } else {
            $message = "تم حذف الفيديو بنجاح";
        }
        return $message;
    }

    function MaxUploadMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "You have 5 images now";
        } else {
            $message = "لديك بالفعل 5 صور حاليا";
        }
        return $message;
    }

    function MaxUploadVMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "You have video now";
        } else {
            $message = "لديك بالفعل فيديو حاليا";
        }
        return $message;
    }

    function ErrorLogin()
    {
        if (app()->getLocale() === 'en') {
            $message = "Invalid information for login";
        } else {
            $message = "بيانات الدخول غير صحيحة";
        }
        //        $locale = App::currentLocale();
        //        if (App::isLocale('en')) {
        //            $message = "Invalid information for login";
        //        } else {
        //            $message = "بيانات الدخول غير صحيحة";
        //        }
        return $message;
    }

    function passNotMsg()
    {
        //        $locale = App::currentLocale();
        //if (App::isLocale('en')) {
        //    $message = "Admin new password and confirm password dose not match";
        //} else {
        //    $message = "كلمة المرور غير متطابقة";
        //}
        if (app()->getLocale() === 'en') {
            config()->set('app.fallback_locale', 'en');
            $message = "Admin new password and confirm password dose not match";
        } else {
            config()->set('app.fallback_locale', 'ar');
            $message = "كلمة المرور غير متطابقة";
        }
        return $message;
    }

    function curPassMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "Your current password is incorrect";
        } else {
            $message = "كلمة المرور الحالية غير صحيحة";
        }
        return $message;
    }

    function NotFoundMsg()
    {
        if (app()->getLocale() === 'en') {
            $message = "Data not found";
        } else {
            $message = "لا يوجد بيانات";
        }
        return $message;
    }
}
