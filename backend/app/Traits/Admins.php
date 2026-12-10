<?php

namespace App\Traits;

use App\Models\Auth\UserInvitation;

trait Admins
{
    /**
     * Get user logged in
     *
     * @return object
     */
    public function getCurrentUser()
    {
        return admin();
    }

    /**
     * Check user dashboard assignment
     *
     * @param  $id
     *
     * @return boolean
     */
    public function isUserDashboard($id)
    {
        $user = admin();

        if (empty($user)) {
            return app()->runningInConsole() ? true : false;
        }

        $dashboard = null;

        return !empty($dashboard);
    }

    public function isNotUserDashboard($id)
    {
        return !$this->isUserDashboard($id);
    }

    public function getLandingPageOfUser()
    {
        $user = admin();

        if (empty($user)) {
            return route('adminLogin');
        }

        // $route_name = $user->isCustomer() ? 'portal.dashboard' : $user->landing_page;


        return route('dashboard', ['admin_id' => admin()->id]);
    }

    /**
     * Checks if the given user has a pending invitation.
     *
     * @return bool
     */
    public function hasPendingInvitation()
    {
        return $this->getPendingInvitation() ? true : false;
    }

    /**
     * Returns if the given user has a pending invitation.
     *
     * @return null|UserInvitation
     */
    public function getPendingInvitation()
    {
        return UserInvitation::where('user_id', $this->id)->first();
    }
}
