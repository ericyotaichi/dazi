import Vue from "vue";
import VueRouter from "vue-router";
import Home from "../views/Home.vue";

Vue.use(VueRouter);

const routes = [
  {
    path: "/login",
    name: "登入",
    component: () => import("../views/Login.vue"),
  },
  {
    path: "/",
    name: "首頁",
    component: Home,
  },
  {
    path: "/member_manage",
    name: "會員管理",
    component: () => import("../views/Members/index.vue"),
  },
  {
    path: "/points_aduit",
    name: "會員儲值審核",
    component: () => import("../views/PointsAudit/index.vue"),
  },
  {
    path: "/program_manage",
    name: "點數方案管理",
    component: () => import("../views/Programs/index.vue"),
  },
  {
    path: "/rule_manage",
    name: "扣點規則管理",
    component: () => import("../views/RuleSet/index.vue"),
  },
  {
    path: "/invoice_manage",
    name: "發票管理",
    component: () => import("../views/Invoice/index.vue"),
  },
  {
    path: "/directory_manage",
    name: "會員通訊錄管理",
    component: () => import("../views/DirectoryManagement/index.vue"),
  },
  {
    path: "/user_manage",
    name: "後台帳號管理",
    component: () => import("../views/Users/index.vue"),
  },
  {
    path: "/cycle_manage",
    name: "週期性預約管理",
    component: () => import("../views/CycleProgram/index.vue"),
  },
  {
    path: "/message_history",
    name: "會員訊息紀錄",
    component: () => import("../views/MessageHistory/index.vue"),
  },
  {
    path: "/date_message_count",
    name: "會員訊息量查詢",
    component: () => import("../views/DateMessageCount/index.vue"),
  },
  {
    path: "/directory_group",
    name: "會員通訊錄群組管理",
    component: () => import("../views/DirectoryGroup/index.vue"),
  },
  {
    path: "/points_management",
    name: "會員點數管理",
    component: () => import("../views/PointManagement/index.vue"),
  },
  {
    path: "/carousel",
    name: "大圖輪播管理",
    component: () => import("../views/Carousel/index.vue"),
  },
  {
    path: "/news",
    name: "最新消息",
    component: () => import("../views/News/index.vue"),
  },
  {
    path: "/articles/create",
    name: "新增文章",
    component: () => import("../views/NewsCreate/index.vue"),
  },
  {
    path: "/article/:id",
    name: "編輯文章",
    component: () => import("../views/NewsEdit/index.vue"),
  },
  {
    path: "/company_info",
    name: "公司資訊管理",
    component: () => import("../views/CompanyInfo/index.vue"),
  },
];

const router = new VueRouter({
  routes,
  mode: "history",
  base: "/dazi_admin/",
  scrollBehavior() {
    document.getElementById("app").scrollIntoView();
  },
});

const VueRouterPush = VueRouter.prototype.push;
VueRouter.prototype.push = function push(to) {
  return VueRouterPush.call(this, to).catch((err) => err);
};

export default router;
