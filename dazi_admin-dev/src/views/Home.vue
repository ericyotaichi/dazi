<template>
  <div
    id="Home"
    class="grey lighten-4 d-flex flex-column justify-center align-center"
  >
    <HelloWorld />
    <DeleteDialog />
    <ChartDialog ref="ChartDialog" />
    <div>
      <v-btn color="primary" @click="GetTraffic">流量統計</v-btn>
      <v-btn class="ml-4" color="error" @click="OpenDeleteDialog"
        >刪除數據</v-btn
      >
    </div>
  </div>
</template>

<script>
import HelloWorld from "@/components/HelloWorld.vue";
import DeleteDialog from "@/components/DeleteDataDialog";
import ChartDialog from "@/components/ChartDataDialog";

export default {
  name: "Home",
  components: {
    HelloWorld,
    DeleteDialog,
    ChartDialog,
  },
  methods: {
    // 開啟流量統計視窗
    GetTraffic() {
      this.$refs.ChartDialog.Open();
    },
    // 開啟刪除數據視窗
    OpenDeleteDialog() {
      this.$store.commit("SetDeleteData", true);
    },
  },
};
</script>

<style lang="scss" scoped>
#Home {
  height: 100%;
}
</style>