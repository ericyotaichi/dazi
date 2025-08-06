import Vue from "vue";
import VueRouter from "vue-router";
import Home from "../views/Home/index.vue";

Vue.use(VueRouter);

const routes = [
  {
    path: "/",
    name: "Home",
    component: Home,
  },
  {
    path: "/about",
    name: "About",
    component: () => import("../views/About/index.vue"),
  },
  {
    path: "/news/list/:page",
    name: "NewsList",
    component: () => import("../views/NewsList/index.vue"),
  },
  {
    path: "/news/page/:id",
    name: "NewsPage",
    component: () => import("../views/NewsPage/index.vue"),
  },
  {
    path: "/programs",
    name: "Programs",
    component: () => import("../views/Programs/index.vue"),
  },
  {
    path: "/docs",
    name: "Docs",
    component: () => import("../views/DownloadCenter/index.vue"),
  },
  {
    path: "/api_center",
    name: "APICenter",
    component: () => import("../views/APICenter/index.vue"),
  },
  {
    path: "/login",
    name: "Login",
    component: () => import("../views/Login/index.vue"),
  },
  {
    path: "/sign_up",
    name: "SignUp",
    component: () => import("../views/SignUp/index.vue"),
  },
  {
    path: "/forgot_password",
    name: "ForgotPassword",
    component: () => import("../views/ForgotPassword/index.vue"),
  },
  {
    path: "/mid",
    name: "MIDResult",
    component: () => import("../views/MID/index.vue"),
  },
  {
    path: "/sms/",
    component: () => import("../views/SMS/Main/index.vue"),
    children: [
      {
        path: "send_sms",
        name: "SendSms",
        component: () => import("../views/SMS/SendSms/index.vue"),
      },
      {
        path: "send_adv_sms",
        name: "SendAdvSms",
        component: () => import("../views/SMS/SendAdvSms/index.vue"),
      },
      {
        path: "send_cycle_sms",
        name: "SendCycleSms",
        component: () => import("../views/SMS/SendCycleSms/index.vue"),
      },
      {
        path: "manage_can_message",
        name: "ManageCanMessage",
        component: () => import("../views/SMS/ManageCanMessage/index.vue"),
      },
      {
        path: "manage_reservation",
        name: "ManageReservation",
        component: () =>
          import("../views/SMS/ManageReservationMessage/index.vue"),
      },
      {
        path: "manage_cycle",
        name: "ManageCycle",
        component: () => import("../views/SMS/ManageCycleMessage/index.vue"),
      },
      {
        path: "manage_group",
        name: "ManageGroup",
        component: () => import("../views/SMS/ManageDirectoryGroup/index.vue"),
      },
      {
        path: "manage_contact_info",
        name: "ManageContactInfo",
        component: () =>
          import("../views/SMS/ManageDirectoryContact/index.vue"),
      },
      {
        path: "upload_contact_info",
        name: "UploadContactInfo",
        component: () => import("../views/SMS/UploadDirectory/index.vue"),
      },
      {
        path: "send_mms",
        name: "SendMMS",
        component: () => import("../views/SMS/SendMMS/index.vue"),
      },
    ],
  },
  {
    path: "/member/",
    component: () => import("../views/Member/Main/index.vue"),
    children: [
      {
        path: "edit_member_info",
        name: "EditMemberInfo",
        component: () => import("../views/Member/EditMemberInfo/index.vue"),
      },
      {
        path: "edit_password",
        name: "EditPassword",
        component: () => import("../views/Member/EditPassword/index.vue"),
      },
      {
        path: "set_notify",
        name: "SetNotify",
        component: () => import("../views/Member/SetNotify/index.vue"),
      },
      {
        path: "buy_points",
        name: "BuyPoints",
        component: () => import("../views/Member/BuyPoints/index.vue"),
      },
      {
        path: "buy_history",
        name: "BuyHistory",
        component: () => import("../views/Member/BuyHistory/index.vue"),
      },
      {
        path: "point_history",
        name: "PointHistory",
        component: () => import("../views/Member/PointHistory/index.vue"),
      },
      {
        path: "bill_send_status",
        name: "BillSendStatus",
        component: () => import("../views/Member/BillSendStatus/index.vue"),
      },
      {
        path: "message_history/:type/:id/:date",
        name: "MessageHistory",
        component: () => import("../views/Member/MessageHistory/index.vue"),
      },
      {
        path: "message_history_list",
        name: "MessageHistoryList",
        component: () => import("../views/Member/MessageHistoryList/index.vue"),
      },
    ],
  },
  {
    path: "/error_page",
    name: "ErrorPage",
    component: () => import("../views/ErrorPage/index.vue"),
  },
  {
    path: "*",
    redirect: "/error_page",
  },
];

const router = new VueRouter({
  routes,
  mode: "history",
  scrollBehavior() {
    document.getElementById("app").scrollIntoView();
  },
});

const VueRouterPush = VueRouter.prototype.push;
VueRouter.prototype.push = function push(to) {
  return VueRouterPush.call(this, to).catch((err) => err);
};

export default router;
