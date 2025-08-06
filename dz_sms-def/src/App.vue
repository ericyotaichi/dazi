<template>
  <div id="app" class="flex flex-col w-full lg:pt-20 sm:pt-16 pt-14">
    <MainLoading />
    <MainNav />
    <MainDialog />
    <MainAlert />
    <router-view class="flex-1 w-full" @set-meta="SetMetaData" />
    <MainFooter />
  </div>
</template>

<script>
import { CheckAccount } from "@/api/member";
import { DeleteCookie, GetCookie } from "@/common/cookie";
import { GetMetaData } from "@/common/meta";
import MainNav from "@/components/MainNav/index";
import MainFooter from "@/components/MainFooter/index";
import MainAlert from "@/components/MainAlert/index";
import MainDialog from "@/components/MainDialog/index";
import MainLoading from "@/components/MainLoading/index";
export default {
  name: "app",
  components: {
    MainNav,
    MainFooter,
    MainAlert,
    MainDialog,
    MainLoading,
  },
  data() {
    return {
      meta_data: null,
    };
  },
  methods: {
    // 檢查是否登入
    CheckLogin() {
      let account = GetCookie("user_data");
      if (account == null) {
        this.Logout();
        return false;
      }
      CheckAccount().then((res) => {
        if (res == "error") {
          this.Logout();
        }
      });
    },
    // 登出，轉跳登入頁面
    Logout() {
      DeleteCookie("user_data");
      this.$store.commit("SetUserData", null);
      this.$store.commit("SetLoginStatus", false);
      this.$router.push("/login");
    },
    // 設定MetaTag
    SetMetaData(title, content, image) {
      this.meta_data = GetMetaData(title, content, image);
    },
  },
  watch: {
    $route() {
      if (
        this.$route.path.indexOf("/sms/") != -1 ||
        this.$route.path.indexOf("/member/") != -1
      ) {
        this.CheckLogin();
      }
    },
  },
  metaInfo() {
    return this.meta_data;
  },
};
</script>

