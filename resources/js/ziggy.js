  const Ziggy = {"url":"http:\/\/127.0.0.1:8000","port":8000,"defaults":{},"routes":{"ignition.healthCheck":{"uri":"_ignition\/health-check","methods":["GET","HEAD"]},"ignition.executeSolution":{"uri":"_ignition\/execute-solution","methods":["POST"]},"ignition.updateConfig":{"uri":"_ignition\/update-config","methods":["POST"]},"users.index":{"uri":"user","methods":["GET","HEAD"]},"users.store":{"uri":"user","methods":["POST"]},"users.create":{"uri":"user\/create","methods":["GET","HEAD"]},"escola.index":{"uri":"escola","methods":["GET","HEAD"]},"turma.index":{"uri":"turma","methods":["GET","HEAD"]}}};
if (typeof window !== 'undefined' && typeof window.Ziggy !== 'undefined') {
  Object.assign(Ziggy.routes, window.Ziggy.routes);
}
export { Ziggy };
