<template src="./template.html"></template>

<script>
import SideMenu from "@/components/Member/Menu/index";
import { DeleteCookie } from "@/common/cookie";
export default {
  name: "MemberMain",
  components: {
    SideMenu,
  },
  methods: {
    Logout() {
      DeleteCookie("user_token");
      DeleteCookie("user_data");
      this.$store.commit("SetLoginStatus", false);
      this.$store.commit("SetUserData", {});
      this.$router.push("/login");
    },
    SetMetaData(title = "", content = "", image = "") {
      this.$emit("set-meta", title, content, image);
    },
  },
  computed: {
    user_data() {
      return this.$store.state.user_data;
    },
  },
};
</script>