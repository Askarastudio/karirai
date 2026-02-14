import { useToast as useToastification } from 'vue-toastification'

export function useToast() {
  const toast = useToastification()

  const success = (message, options = {}) => {
    toast.success(message, {
      timeout: 3000,
      closeOnClick: true,
      pauseOnHover: true,
      ...options
    })
  }

  const error = (message, options = {}) => {
    toast.error(message, {
      timeout: 5000,
      closeOnClick: true,
      pauseOnHover: true,
      ...options
    })
  }

  const warning = (message, options = {}) => {
    toast.warning(message, {
      timeout: 4000,
      closeOnClick: true,
      pauseOnHover: true,
      ...options
    })
  }

  const info = (message, options = {}) => {
    toast.info(message, {
      timeout: 3000,
      closeOnClick: true,
      pauseOnHover: true,
      ...options
    })
  }

  return {
    success,
    error,
    warning,
    info,
    toast
  }
}
