import { post, get, post_form } from "@/common/request";

// 訊息記錄相關
export function GetMessageHistory(start_date, end_date) {
  return post("member/message/record", {
    Data: { DateStart: start_date, DateEnd: end_date },
  });
}

// 週期性簡訊相關
export function GetScheduleMessage() {
  return get("member/message/schedule/get");
}
export function DelScheduleMessage(id) {
  return get("member/message/schedule/del/" + id);
}
export function SendScheduleMessage(data) {
  return post("member/message/schedule/create", { Data: data });
}

// 預約簡訊相關
export function GetReservedMessage() {
  return get("member/message/reserved");
}
export function CancelReservedMessage(id_group) {
  if (id_group.length > 100) {
    const chunkSize = 100;
    let promise_list = [];

    for (let i = 0; i < id_group.length; i += chunkSize) {
      const chunk = id_group.slice(i, i + chunkSize);
      promise_list.push(
        post("member/message/reserved/cancel", {
          MessageSendDetailID: chunk,
        })
      );
    }

    return Promise.all(GetPromise(promise_list)).then(
      (res) => {
        if (promise_list.length == res.length) {
          return res;
        }
      },
      (err) => console.log(err)
    );
  } else {
    return post("member/message/reserved/cancel", {
      MessageSendDetailID: id_group,
    });
  }
}

// 進階簡訊相關
export function SendAdvSMSData(data) {
  const form = new FormData();
  Object.keys(data).forEach((item) => {
    form.append(item, data[item]);
  });
  return post_form("member/message/send/attr", form);
}

// 一般簡訊
export function SendMessage(content, send_time, phone_list) {
  return post("member/message/send", {
    Data: {
      Content: content,
      SendTime: send_time,
      Phone: phone_list,
    },
  });
}

function GetPromise(promiseList) {
  return promiseList.map((promise) => promise.then((res) => res));
}
