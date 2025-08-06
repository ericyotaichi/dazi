<template>
  <div id="Login">
    <v-container fluid class="d-flex justify-center align-center">
      <v-card class="mx-auto rounded" max-width="90%" width="450">
        <v-toolbar class="blue-grey darken-2 elevation-0" dark>
          <v-toolbar-title class="font-weight-black"
            >後台系統登入</v-toolbar-title
          >
        </v-toolbar>
        <v-card-text class="px-6 pb-0">
          <v-form ref="LoginForm" v-model="valid" lazy-validation>
            <v-text-field
              v-model="account"
              name="account"
              :rules="rules"
              label="帳號"
              required
            ></v-text-field>

            <v-text-field
              v-model="password"
              name="password"
              :rules="rules"
              label="密碼"
              type="password"
              @keydown.enter="Validate"
              required
            ></v-text-field>
          </v-form>
        </v-card-text>
        <v-card-actions class="px-4 pb-4">
          <v-spacer></v-spacer>
          <v-btn color="blue-grey darken-2" dark @click="Validate">
            登入
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-container>
  </div>
</template>

<script>
import { Login } from "@/api/account";
import { SetCookie } from "@/common/cookie";
export default {
  name: "Login",
  data() {
    return {
      valid: false,
      account: "",
      password: "",
      rules: [(v) => !!v || "此欄位不得留空"],
    };
  },
  methods: {
    // 驗證表單
    Validate() {
      this.$refs.LoginForm.validate();
      this.$nextTick(() => {
        this.valid ? this.Login() : "";
      });
    },
    // 登入
    Login() {
      Login(this.account, this.password).then((res) => {
        if (res.code == 200) {
          SetCookie(
            "account",
            JSON.stringify({
              account: res.Data.Admin.Account,
              id: res.Data.Admin.AdminID,
              name: res.Data.Admin.Nickname,
            }),
            0.021
          );
          SetCookie("user_token", res.Data.Token, 0.021);
          this.$router.push("/");
        }
      });
    },
  },
};
</script>

<style lang="scss" scoped>
#Login {
  height: 100%;

  .container {
    height: 100%;
  }
}
</style>