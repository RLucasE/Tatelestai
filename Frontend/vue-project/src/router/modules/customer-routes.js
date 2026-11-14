export default [
  {
    path: "/customer",
    name: "customer",
    component: () => import("@/components/layouts/customer/CustomerLayout.vue"),
    redirect: { name: "customer-offers" },
    children: [
      {
        path: "offers",
        name: "customer-offers",
        component: () =>
          import("@/components/layouts/customer/customerCards.vue"),
        meta: {
          requiresAuth: true,
          requiresCustomer: true,
        },
      },
      {
        path: "offers/:id",
        name: "customer-offer-detail",
        component: () =>
          import("@/components/layouts/customer/CustomerOfferDetail.vue"),
        meta: {
          requiresAuth: true,
          requiresCustomer: true,
        },
      },
      {
        path: "profile",
        name: "customer-profile",
        component: () =>
          import("@/components/layouts/customer/CustomerProfile.vue"),
        meta: {
          requiresAuth: true,
          requiresCustomer: true,
        },
      },
      {
        path: "reports",
        name: "customer-reports",
        component: () =>
          import("@/components/layouts/customer/CustomerReports.vue"),
        meta: {
          requiresAuth: true,
          requiresCustomer: true,
        },
      },
      {
        path: "carrito",
        alias: ["cart"],
        name: "cart",
        component: () =>
          import("@/components/layouts/customer/CustomerCart.vue"),
        meta: {
          requiresAuth: true,
          requiresCustomer: true,
        },
      },
      {
        path: "purchases",
        name: "customer-purchases",
        component: () =>
          import("@/components/layouts/customer/CustomerPurchases.vue"),
        meta: {
          requiresAuth: true,
          requiresCustomer: true,
        },
      },
      {
        path: "history",
        name: "customer-history",
        component: () =>
          import("@/components/layouts/customer/CustomerHistory.vue"),
        meta: {
          requiresAuth: true,
          requiresCustomer: true,
        },
      },
      {
        path: "purchase-confirmation/:token",
        name: "purchase-confirmation",
        component: () =>
          import("@/components/layouts/customer/PurchaseConfirmation.vue"),
        meta: {
          requiresAuth: true,
          requiresCustomer: true,
        },
      },
      {
        path: "payment/return",
        name: "customer-payment-return",
        component: () =>
          import("@/components/layouts/customer/PaymentReturn.vue"),
        meta: {
          requiresAuth: true,
          requiresCustomer: true,
        },
      },
      {
        path: "establishment/:id",
        name: "establishment-view",
        component: () =>
          import("@/components/layouts/customer/EstablishmentView.vue"),
        meta: {
          requiresAuth: true,
          requiresCustomer: true,
        },
      },
    ],
    meta: {
      requiresAuth: true,
      requiresCustomer: true,
    },
  },
];
