<template>
  <v-app id="app">
    <MainLoading />
    <MainSnackBar />
    <MainDialog />
    <v-navigation-drawer
      color="blue-grey darken-2"
      id="MainLeftDrawer"
      v-model="drawer"
      app
      v-if="$route.name != '登入'"
    >
      <v-sheet color="blue-grey darken-2" class="pa-4 d-flex align-center">
        <v-avatar class="mb-0" color="white darken-1" size="44">
          <span class="pink--text text--darken-4 headline font-weight-black">{{
            GetAccountInfo().name[0]
          }}</span>
        </v-avatar>

        <p class="text-caption mb-0 ml-4 white--text">
          {{ GetAccountInfo().name }}・管理員
        </p>
      </v-sheet>
      <MainLeftDrawer />
    </v-navigation-drawer>

    <v-app-bar app color="white" v-if="$route.name != '登入'">
      <v-app-bar-nav-icon @click="drawer = !drawer"></v-app-bar-nav-icon>

      <v-toolbar-title class="font-weight-black">{{
        $route.name
      }}</v-toolbar-title>
      <v-spacer></v-spacer>
      <v-btn class="blue-grey--text text--darken-2" text @click="Logout"
        >登出</v-btn
      >
    </v-app-bar>

    <v-main class="grey lighten-4">
      <router-view class="router_view"></router-view>
    </v-main>
  </v-app>
</template>


<script>
import { DeleteCookie, GetCookie } from "@/common/cookie";
import MainLeftDrawer from "./components/MainLeftDrawer/index";
import MainSnackBar from "./components/MainSnackBar/index";
import MainDialog from "./components/MainDialog/index";
import MainLoading from "./components/MainLoading/index";

export default {
  name: "app",
  components: {
    MainSnackBar,
    MainLeftDrawer,
    MainDialog,
    MainLoading,
  },
  data() {
    return {
      drawer: true,
    };
  },
  methods: {
    // 登出
    Logout(msg = "您已成功登出") {
      DeleteCookie("account");
      DeleteCookie("user_token");
      this.$router.push("/login");
      this.$store.commit("SetSnackBar", {
        status: true,
        content: msg,
      });
    },
    // 取得管理員資訊
    GetAccountInfo() {
      if (GetCookie("account") == null) {
        this.Logout("帳號驗證錯誤，請重新登入");
        return { name: "" };
      } else {
        return JSON.parse(this.$cookie.get("account"));
      }
    },
  },
  created() {
    if (
      GetCookie("account") == null ||
      (GetCookie("user_token") == null && this.$route.name != "登入")
    ) {
      this.$router.push("/login");
    }
  },
  filters: {},
};
</script>

<style lang="scss">
.router_view {
  height: 100%;
  padding: 60px;

  .v-sheet.v-toolbar {
    border-radius: 4px;
  }

  .StatusFilter {
    max-width: 180px !important;
  }

  .SearchInput {
    max-width: 300px !important;
  }
}
</style>