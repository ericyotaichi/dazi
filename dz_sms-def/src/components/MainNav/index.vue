<template src="./template.html"></template>

<script>
import { DeleteCookie } from "@/common/cookie";
export default {
  name: "MainNav",
  data() {
    return {
      nav_data: [
        {
          title: "關於我們",
          link: "/about",
        },
        {
          title: "最新消息",
          link: "/news/list/1",
        },
        {
          title: "儲值說明",
          link: "/programs",
        },
        {
          title: "簡訊發送",
          link: "/sms/send_sms",
        },
        {
          title: "API介接",
          link: "/api_center",
        },
        {
          title: "教學文件",
          link: "/docs",
        },
      ],
      active_item: -1,
      menu_open: false,
      mb_list_class: "",
    };
  },
  methods: {
    Logout() {
      DeleteCookie("user_token");
      DeleteCookie("user_data");
      this.$store.commit("SetLoginStatus", false);
      this.$store.commit("SetUserData", {});
      this.$router.push("/");
    },
  },
  watch: {
    menu_open() {
      this.menu_open
        ? (this.mb_list_class = "max-h-screen sm:pt-20 pt-14 overflow-visible")
        : (this.mb_list_class = "");
    },
  },
  computed: {
    menu_icon() {
      return this.menu_open ? "close" : "menu";
    },
    login_status() {
      return this.$store.state.login_status;
    },
  },
};
</script>

<style lang="scss" scoped>
i.arrow_icon {
  width: 0;
  height: 0;
  border-style: solid;
  border-width: 2.5px 0 2.5px 4.3px;
  border-color: transparent transparent transparent #fff;
  transition: all 0.3s;

  &.active {
    border-color: transparent transparent transparent rgb(59, 130, 246);
    transform: rotate(90deg);
  }
}
</style>